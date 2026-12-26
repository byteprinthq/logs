<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Pterodactyl\Contracts\Servers\ReadsServerLogs;
use Pterodactyl\Facades\Activity;
use Pterodactyl\Models\Server;
use Pterodactyl\Services\Daemon\DaemonConnection;
use Pterodactyl\Services\Extensions\ExtensionRepository;
use Throwable;

/** Finding, reading and looking for known problems. Everything here needs the panel's rights to see and to read files. */
final readonly class LogsController
{
    /** What the console holds, as if it were a file. */
    private const string CONSOLE = 'console';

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
        $asked = $request->validate(['path' => 'required|string|max:2048', 'from' => 'integer|min:0', 'to' => 'integer|min:1', 'at' => 'integer|min:0', 'bytes' => 'integer|min:1024|max:'.Reader::PART]);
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
        if ($request->boolean('hint') && ! Owner::get('hint')) {
            return $this->plain(['found' => [], 'errors' => [], 'looked' => [], 'slow' => [], 'early' => false]);
        }
        $user = $request->user();
        $reader = new Reader($server, $user);
        $sees = $user->can('websocket.connect', $server);
        $given = $asked['path'] ?? null;
        abort_if($given === self::CONSOLE && ! $sees, 403, Owner::say('not_allowed'));

        $paths = $given === null ? $this->newest($server) : ($given === self::CONSOLE ? [] : [$this->log($server, $given)]);
        $known = new Known(Owner::rules());
        $found = $errors = $looked = [];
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
            $errors = [...$errors, ...$this->errors($end)];
        }
        if ($sees && ($given === null || $given === self::CONSOLE)) {
            try {
                $part = $reader->console($this->console);
                $looked[] = ['path' => self::CONSOLE, 'whole' => false];
                $found = [...$found, ...array_map(fn (array $one): array => ['path' => self::CONSOLE] + $one, $known->find([$part]))];
            } catch (Throwable $problem) {
                if ($given !== null) {
                    throw $problem;
                }
            }
        }

        $found = array_map(fn (array $one): array => $this->orWebPage($server, $one), $found);

        return $this->plain(['found' => $this->once($found), 'errors' => array_slice($errors, -3), 'looked' => $looked, 'slow' => array_keys($known->slow), 'early' => $known->early]);
    }

    /** The same thing in the log and in the console is one thing. */
    private function once(array $found): array
    {
        $kept = [];
        foreach ($found as $one) {
            $kept[$one['title']] ??= $one;
        }
        $order = ['stop' => 0, 'problem' => 1, 'hint' => 2];
        $kept = array_values($kept);
        usort($kept, fn (array $a, array $b): int => $order[$a['level']] <=> $order[$b['level']]);

        return array_slice($kept, 0, 12);
    }

    /** @return list<string> */
    private function newest(Server $server): array
    {
        $files = $this->finder->all($server);
        $log = array_find($files, fn (array $file): bool => $file['kind'] === 'log' && $file['size'] > 0);
        // An old crash says nothing about today.
        $crash = array_find($files, fn (array $file): bool => $file['kind'] === 'crash' && ($log === null || strtotime($file['at']) > strtotime($log['at']) - 600));

        return array_values(array_filter([$log['path'] ?? null, $crash['path'] ?? null]));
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
