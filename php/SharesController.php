<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Pterodactyl\Contracts\Servers\ReadsServerLogs;
use Pterodactyl\Facades\Activity;
use Pterodactyl\Models\Server;

/** Showing a log to people without an account. First a preview without private things, then exactly that preview gets an address. */
final class SharesController
{
    public function index(Request $request, Server $server): JsonResponse
    {
        $this->may($request, $server);

        return new JsonResponse(['shares' => Share::query()->with('user')->where('server_id', $server->id)->where('ends_at', '>', now())->orderByDesc('id')
            ->get(['id', 'server_id', 'user_id', 'path', 'address', 'lines', 'size', 'ends_at', 'created_at'])->map(fn (Share $share): array => $share->shown()),
            // Over here, but perhaps still to be read there. Who lost the right is no longer named to the others.
            'open' => Sent::open()->where('server_id', $server->id)->whereIn('reason', ['time', 'withdrawn'])->orderByDesc('id')->limit(50)->get()->map(fn (Sent $one): array => $one->shown())]);
    }

    /** Reads the log again itself: what a browser sends is never published. */
    public function preview(Request $request, Server $server, ReadsServerLogs $console): JsonResponse
    {
        $this->may($request, $server);
        // Said before the work of a preview, not after the person has looked through it.
        $this->room($server);
        $asked = $request->validate(['path' => 'required|string|max:2048', 'to' => 'nullable|integer|min:1|max:1125899906842624', 'words' => 'array|max:20', 'words.*' => ['string', 'min:2', 'max:100', 'not_regex:/[\r\n\x00]/']]);
        $user = $request->user();
        $reader = new Reader($server, $user);
        if ($asked['path'] === 'console') {
            Owner::need($user, $server, 'websocket.connect');
            $path = 'console.log';
            $part = $reader->console($console);
        } else {
            $path = Path::clean($asked['path']);
            if (Finder::kind($server, $path) === null) {
                throw app(Finder::class)->missing($server, $asked['path'], 'no_log');
            }
            $part = $reader->part($path, isset($asked['to']) ? ['to' => (int) $asked['to']] : [], Reader::PART);
        }
        if ($part->lines === []) {
            throw new Refused('nothing');
        }
        // A line that was cut may end in the middle of a password, which then no longer looks like one.
        $text = implode("\n", array_map(fn (string $line): string => (string) preg_replace('~\S{0,200}( … \+\d+)$~u', '$1', $line), $part->lines));
        $cleaner = new Cleaner(Cleaner::secrets($server), array_values(array_map(strval(...), $asked['words'] ?? [])));
        $text = $cleaner->clean($text);

        Share::query()->where('server_id', $server->id)->where('user_id', $user->id)->whereNull('ends_at')->delete();
        $share = Share::query()->create(['server_id' => $server->id, 'user_id' => $user->id, 'path' => $path, 'text' => (string) gzencode($text, 6), 'lines' => count($part->lines), 'size' => strlen($text), 'counts' => $cleaner->counts]);

        return (new JsonResponse(['id' => $share->id, 'text' => $text, 'counts' => (object) $cleaner->counts, 'lines' => $share->lines, 'size' => $share->size, 'whole' => $part->from === 0 && $part->to === $part->size], 200, ['Cache-Control' => 'no-store']))
            ->setEncodingOptions(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function open(Request $request, Server $server, int $share): JsonResponse
    {
        $this->may($request, $server);
        $asked = $request->validate(['hours' => 'required|integer|min:1|max:'.(Owner::days($server) * 24)]);

        return Share::alone($share, function () use ($request, $server, $share, $asked): JsonResponse {
            $share = $this->own($request, $server, $share, false);
            // Pressed twice: the first press made the link, the second one gets the same.
            if ($share->ends_at === null) {
                $this->counted($server, function () use ($share, $asked): void {
                    $share->open((int) $asked['hours']);
                });
                $this->note($server, 'log_shared', $share);
            }

            return new JsonResponse($share->fresh('user')->shown());
        });
    }

    public function send(Request $request, Server $server, int $share, McLogs $outside): JsonResponse
    {
        $this->may($request, $server);
        abort_unless(Owner::mclogs($server), 403, Owner::say('switched_off'));

        return Share::alone($share, function () use ($request, $server, $share, $outside): JsonResponse {
            $share = $this->own($request, $server, $share, true);
            if ($share->ends_at === null) {
                $this->counted($server, function () use ($outside, $share): void {
                    $outside->send($share);
                });
                $this->note($server, 'log_sent', $share);
            }

            return new JsonResponse($share->fresh('user')->shown());
        });
    }

    public function withdraw(Request $request, Server $server, int $share, McLogs $outside): JsonResponse
    {
        // Taking a link back works also where no new ones may be made.
        $this->may($request, $server);

        return Share::alone($share, function () use ($server, $share, $outside): JsonResponse {
            $share = Share::query()->where('server_id', $server->id)->where('ends_at', '>', now())->findOrFail($share);
            if (isset($share->address['id']) && ($share->address['token'] ?? '') === '') {
                throw new Refused('outside_no_key', 422);
            }
            // First it is written down that it is to go. Then the question may fail as often as it likes.
            $sent = $share->finish('withdrawn');
            if ($sent !== null && (Sent::rests() || ! $sent->forget($outside, 20))) {
                $this->note($server, 'log_asked', $share);

                return new JsonResponse(['open' => true], 202);
            }
            $this->note($server, 'log_withdrawn', $share);

            return new JsonResponse(null, 204);
        });
    }

    /** The preview of this person, as long as it is one, or what the same press just made of it. */
    private function own(Request $request, Server $server, int $id, bool $outside): Share
    {
        $share = Share::query()->where('server_id', $server->id)->where('user_id', $request->user()->id)->where('created_at', '>', now()->subHour())->find($id);
        if ($share === null || ($share->ends_at !== null && ($share->ends_at->isPast() || isset($share->address['id']) !== $outside))) {
            throw new Refused('preview_old', 404);
        }
        if ($share->ends_at === null) {
            $this->room($server);
        }

        return $share;
    }

    /** Refuses a new link where the server may have none, or has as many as it may. */
    private function room(Server $server): void
    {
        $most = Owner::links($server);
        abort_if($most === 0, 403, Owner::say('switched_off'));
        if (Share::query()->where('server_id', $server->id)->where('ends_at', '>', now())->count() >= $most) {
            throw new Refused('share_limit', 422, ['count' => $most]);
        }
    }

    /** Counted and made in one go: two links asked for at once cannot both take the last place. */
    private function counted(Server $server, \Closure $make): void
    {
        try {
            Cache::lock("logs:links:$server->id", 90)->block(30, function () use ($server, $make): void {
                $this->room($server);
                $make();
            });
        } catch (LockTimeoutException) {
            throw new Refused('busy_share', 429);
        }
    }

    private function may(Request $request, Server $server): void
    {
        Owner::need($request->user(), $server, 'file.read', 'file.read-content', 'ext.logs.share');
        abort_unless((bool) Owner::get('share_on'), 403, Owner::say('switched_off'));
    }

    private function note(Server $server, string $word, Share $share): void
    {
        Activity::event('logs:'.substr($word, 4))->subject($server)->description(Owner::say($word, ['file' => $share->path]))->property('file', '/'.$share->path)->log();
    }
}
