<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Pterodactyl\Contracts\Servers\ReadsServerLogs;
use Pterodactyl\Facades\Activity;
use Pterodactyl\Facades\Extensions;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;
use Pterodactyl\Services\Daemon\DaemonConnection;
use Pterodactyl\Services\Extensions\ExtensionRepository;
use Throwable;

/** Finding, reading and looking for known problems. Everything here needs the panel's rights to see and to read files. */
final readonly class LogsController
{
    /** What the console holds, as if it were a file. */
    private const string CONSOLE = 'console';

    /** The most of a pasted log. */
    private const int OWN = 4 * 1024 * 1024;

    public function __construct(private Finder $finder, private ReadsServerLogs $console) {}

    public function index(Request $request, Server $server): JsonResponse
    {
        $this->may($request, $server);
        $user = $request->user();
        $shares = Owner::get('share_on') && Owner::shares($user, $server);

        return new JsonResponse([
            'files' => $this->finder->all($server, $request->boolean('fresh')),
            'console' => $user->can('websocket.connect', $server),
            'share' => $shares ? ['days' => Owner::days($server), 'mclogs' => Owner::mclogs($server), 'most' => Owner::links($server), 'open' => Share::query()->where('server_id', $server->id)->where('ends_at', '>', now())->count(), 'waiting' => Sent::open()->where('server_id', $server->id)->whereIn('reason', ['time', 'withdrawn'])->count()] : null,
        ]);
    }

    public function read(Request $request, Server $server): JsonResponse
    {
        $this->may($request, $server);
        $asked = $request->validate(['path' => 'required|string|max:2048', 'from' => 'integer|min:0|max:1125899906842624', 'to' => 'integer|min:1|max:1125899906842624', 'at' => 'integer|min:0|max:1125899906842624', 'bytes' => 'integer|min:1024|max:'.Reader::PART]);
        $where = array_map(intval(...), array_intersect_key($asked, ['from' => 0, 'to' => 0, 'at' => 0]));
        abort_if(count($where) > 1, 422);
        $reader = new Reader($server, $request->user());
        if ($asked['path'] === self::CONSOLE) {
            Owner::need($request->user(), $server, 'websocket.connect');

            return $this->plain($reader->console($this->console));
        }
        $path = $this->log($server, $asked['path']);
        $this->note($request, $server, $path);

        return $this->plain($reader->part($path, $where, (int) ($asked['bytes'] ?? 1024 * 1024)));
    }

    /** Hits in the whole file, however big it is. */
    public function find(Request $request, Server $server): JsonResponse
    {
        $this->may($request, $server);
        $asked = $request->validate(['path' => 'required|string|max:2048', 'text' => ['nullable', 'required_without:problems', 'string', 'max:300', 'not_regex:/[\r\n\x00]/'], 'problems' => 'boolean']);
        $path = $this->log($server, $asked['path']);
        $this->note($request, $server, $path);

        return $this->plain((new Reader($server, $request->user()))->find($path, $request->boolean('problems') ? null : $asked['text']));
    }

    /** Known problems of one file, or of the newest log, the crash report that belongs to it, and the console. */
    public function check(Request $request, Server $server): JsonResponse
    {
        $this->may($request, $server);
        $asked = $request->validate(['path' => 'nullable|string|max:2048', 'hint' => 'boolean']);
        $hint = $request->boolean('hint');
        if ($hint && ! Owner::get('hint')) {
            return $this->plain(['found' => [], 'errors' => [], 'looked' => [], 'slow' => [], 'early' => false]);
        }
        $user = $request->user();
        $reader = new Reader($server, $user);
        $sees = $user->can('websocket.connect', $server);
        $given = $asked['path'] ?? null;
        abort_if($given === self::CONSOLE && ! $sees, 403, Owner::say('not_allowed'));

        $paths = $given === null ? $this->finder->newest($server) : ($given === self::CONSOLE ? [] : [$this->log($server, $given)]);
        $known = new Known(Owner::rules());
        $found = $errors = $looked = $runs = [];
        foreach ($paths as $path) {
            try {
                $parts = $reader->ends($path);
            } catch (Throwable $problem) {
                if ($given !== null) {
                    throw $problem;
                }

                continue;   // the other places may still tell
            }
            $this->note($request, $server, $path);
            $end = $parts[count($parts) - 1];
            $looked[] = ['path' => $path, 'whole' => count($parts) === 1 && $end->from === 0];
            $found = [...$found, ...$known->find($parts)];
            $runs[] = ['path' => $path] + $known->run;
            $errors = [...$errors, ...$this->errors($end)];
        }
        if ($sees && ($given === null || $given === self::CONSOLE)) {
            try {
                $part = $reader->console($this->console);
                $looked[] = ['path' => self::CONSOLE, 'whole' => false];
                $found = [...$found, ...array_map(fn (array $one): array => ['path' => self::CONSOLE] + $one, $known->find([$part]))];
                $runs[] = ['path' => self::CONSOLE] + $known->run;
            } catch (Throwable $problem) {
                if ($given !== null) {
                    throw $problem;
                }
            }
        }

        $found = array_map(fn (array $one): array => $this->orWebPage($server, $one), $found);

        $found = Findings::once($found);
        $more = [];
        // The console page only needs the reason. The way out is on the page of the logs.
        if (! $hint) {
            $on = Repair::offered($server);
            $workshop = new Workshop($server, $user);
            $found = array_map(fn (array $one): array => $one + ['repairs' => $on ? $workshop->plans($one) : []], $found);
            $more = $given === null ? ['state' => (new State($server))->of($found, $looked, $runs, $this->finder->all($server), $sees), 'repaired' => $this->repaired($server, $user),
                'asks' => Extensions::isAvailable('helper') && class_exists(\Helper\Finding::class) && $user->can('ext.helper.ask', $server)] : [];
        }
        // What stands in a line is the business of the server, not of the page.
        $found = array_map(fn (array $one): array => array_diff_key($one, ['values' => 0]), $found);

        return $this->plain(['found' => $found, 'errors' => array_slice($errors, -3), 'looked' => $looked, 'slow' => array_keys($known->slow), 'early' => $known->early] + $more);
    }

    public function repair(Request $request, Server $server): JsonResponse
    {
        $this->may($request, $server);
        $asked = $request->validate(['key' => 'required|string|max:20000']);
        abort_unless(Repair::offered($server), 403, Owner::say('switched_off'));
        $repair = (new Workshop($server, $request->user()))->press($asked['key']);

        return $this->plain(['repair' => $repair->shown($request->user(), $server)]);
    }

    /** The way back is open also when the owner has switched repairs off in the meantime. */
    public function back(Request $request, Server $server, int $repair): JsonResponse
    {
        $this->may($request, $server);

        return $this->plain(['repair' => (new Workshop($server, $request->user()))->back($repair)->shown($request->user(), $server)]);
    }

    /** A log somebody pasted or picked. It is looked at and forgotten: nothing of it is stored or written down anywhere. */
    public function inspect(Request $request, Server $server): JsonResponse
    {
        $this->may($request, $server);
        $asked = $request->validate(['text' => 'required_without:path|nullable|string', 'path' => 'required_without:text|nullable|string|max:2048']);
        $given = $asked['path'] ?? null;
        if ($given !== null) {
            $parts = $this->any($request, $server, (string) $given);
        } else {
            $text = (string) $asked['text'];
            if (strlen($text) > self::OWN) {
                throw new Refused('own_big', 422, ['size' => (string) (self::OWN / 1024 / 1024)]);
            }
            $parts = [Part::of('', 0, $text, strlen($text), carets: Finder::carets($server))];
        }
        $known = new Known(Owner::rules());
        $found = array_map(fn (array $one): array => array_diff_key($one, ['values' => 0]), $known->find($parts));
        $end = $parts[count($parts) - 1];

        return $this->plain(['found' => $found, 'errors' => $this->errors($end), 'looked' => [['path' => (string) $given, 'whole' => count($parts) === 1 && $end->from === 0]], 'slow' => array_keys($known->slow), 'early' => $known->early]);
    }

    /**
     * Any text file of the server the person may open in the file manager, also one that is no log.
     *
     * @return list<Part>
     */
    private function any(Request $request, Server $server, string $given): array
    {
        $path = Path::clean($given);
        if ($path === '' || in_array('..', explode('/', $path), true) || Hidden::of($server)->has($path)) {
            throw new Refused('gone', 404);
        }
        // Reading a folder would keep the node busy until it gives up.
        if (! (new Workshop($server, $request->user()))->has($path)) {
            throw new Refused('gone', 404);
        }
        $this->note($request, $server, $path);

        return (new Reader($server, $request->user()))->ends($path);
    }

    /** @return list<array<string, mixed>> */
    private function repaired(Server $server, User $user): array
    {
        return Repair::query()->where('server_id', $server->id)->where('created_at', '>', now()->subDays(Repair::DAYS))->latest('id')->limit(5)->get()
            ->map(fn (Repair $one): array => $one->shown($user, $server))->all();
    }

    /** The last different errors, for the case that no rule fits. */
    private function errors(Part $part): array
    {
        $errors = [];
        for ($n = count($part->lines) - 1; $n >= 0 && count($errors) < 3; $n--) {
            if ($part->marks[$n] === 'e' || $part->marks[$n] === 'c') {
                $line = $part->lines[$n];
                $errors[preg_replace('~\d+~', '0', $line)] ??= ['path' => $part->path, 'at' => $part->place($n), 'line' => mb_substr($line, 0, 400)];
            }
        }

        return array_reverse(array_values($errors));
    }

    private function log(Server $server, string $given): string
    {
        $path = Path::clean($given);
        if (Finder::kind($server, $path) === null) {
            throw $this->finder->missing($server, $given, 'no_log');
        }

        return $path;
    }

    /**
     * Java calls every file it cannot open damaged. One that begins with HTML is a web page saved instead of the program:
     * downloading it again the same way brings the same page, so that is said, with the way out.
     *
     * @param  array<string, mixed>  $found
     * @return array<string, mixed>
     */
    private function orWebPage(Server $server, array $found): array
    {
        if ($found['id'] !== 'jar-broken' || preg_match('/Invalid or corrupt jarfile (?<file>[^\/\\\\]\S*?)\s*$/', (string) ($found['line'] ?? ''), $at) !== 1 || str_contains($at['file'], '..')) {
            return $found;
        }
        $begins = rescue(function () use ($server, $at): string {
            $body = DaemonConnection::forNode($server->node)->request('GET', "/api/servers/$server->uuid/files/contents", ['query' => ['file' => '/'.$at['file']], 'stream' => true])->toPsrResponse()->getBody();
            $head = $body->read(512);
            $body->close();

            return $head;
        }, '', false);
        if (preg_match('/^(\xEF\xBB\xBF)?\s*<(!doctype html|html|head)\b/i', $begins) !== 1) {
            return $found;
        }
        $with = app(ExtensionRepository::class)->discovered()->has('versions');
        $values = ['file' => "\u{2068}{$at['file']}\u{2069}"];

        return ['title' => (string) trans('ext-logs::problems.jar-web.title', $values), 'do' => (string) trans('ext-logs::problems.jar-web.'.($with ? 'do' : 'do_alone'))] + $found;
    }

    private function may(Request $request, Server $server): void
    {
        Owner::need($request->user(), $server, 'file.read', 'file.read-content');
    }

    /** Like opening a file in the panel, but not again for every new line that is followed. */
    private function note(Request $request, Server $server, string $path): void
    {
        if (Cache::add("logs:read:$server->id:{$request->user()->id}:".md5($path), true, 900)) {
            Activity::event('server:file.read')->subject($server)->property('file', '/'.$path)->log();
        }
    }

    private function plain(mixed $data): JsonResponse
    {
        return (new JsonResponse($data, 200, ['Cache-Control' => 'no-store']))->setEncodingOptions(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    }
}
