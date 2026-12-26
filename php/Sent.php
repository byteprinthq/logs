<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;

/**
 * A log that lies at mclo.gs, with the key to delete it there. The row goes only when the log is gone there, never because of its age.
 *
 * @property int $id
 * @property int|null $share_id the link in the list of the server, as long as there is one
 * @property int|null $server_id perhaps deleted by now
 * @property int|null $user_id perhaps deleted by now
 * @property string $server
 * @property string $by
 * @property string $path
 * @property array{link: string, id: string, token: string} $address
 * @property 'time'|'withdrawn'|'right'|'server'|'person'|null $reason
 * @property \Carbon\CarbonImmutable|null $ended_at since then it is to be deleted
 * @property int $tries how often they refused
 * @property \Carbon\CarbonImmutable|null $first_try_at
 * @property \Carbon\CarbonImmutable|null $tried_at
 * @property \Carbon\CarbonImmutable|null $next_at
 * @property \Carbon\CarbonImmutable|null $rest_until
 * @property \Carbon\CarbonImmutable|null $given_up_at
 * @property \Carbon\CarbonImmutable $created_at
 */
final class Sent extends Model
{
    public const null UPDATED_AT = null;

    /** Given up only after so many refusals, over so many days. Tries that were never made do not count. */
    public const int REFUSALS = 20;

    public const int DAYS = 30;

    /** Or when nobody there answered for so many days since the first try. */
    public const int SILENT_DAYS = 180;

    /** So many are asked for in one go, for so many seconds at most. */
    private const int MOST = 10;

    private const float SECONDS = 20;

    protected $table = 'logsx_sent';

    protected $guarded = [];

    protected $hidden = ['address'];

    protected function casts(): array
    {
        return ['address' => 'encrypted:array', 'tries' => 'integer', ...array_fill_keys(['ended_at', 'first_try_at', 'tried_at', 'next_at', 'rest_until', 'given_up_at', 'created_at'], 'immutable_datetime')];
    }

    /** The row for a link to mclo.gs. Null when no key came with it: then there is nothing to be deleted with. */
    public static function of(Share $share): ?self
    {
        if (($share->address['token'] ?? '') === '') {
            return null;
        }
        $row = self::query()->where('share_id', $share->id)->first();
        if ($row !== null && $row->address['id'] !== $share->address['id']) {
            // A database that gave the same number twice.
            $row->end('time');
            $row = null;
        }

        return $row ?? self::query()->create(['share_id' => $share->id, 'server_id' => $share->server_id, 'user_id' => $share->user_id, 'server' => (string) $share->server?->name, 'by' => (string) $share->user?->username, 'path' => $share->path, 'address' => $share->address, 'created_at' => $share->created_at]);
    }

    /** From now on it is to be deleted there. */
    public function end(string $reason): self
    {
        $this->update(['share_id' => null, 'reason' => $this->reason ?? $reason, 'ended_at' => $this->ended_at ?? now()]);

        return $this;
    }

    /** All of a server or an account that is being deleted, in one go. */
    public static function endAll(string $column, int $id, string $reason): void
    {
        self::query()->where($column, $id)->whereNull('ended_at')->update(['share_id' => null, 'reason' => $reason, 'ended_at' => now()]);
    }

    /** Whose link is gone without a word, for example while an older version of this extension was in use. */
    public static function orphans(): void
    {
        self::query()->whereNotNull('share_id')->whereNotIn('share_id', Share::query()->select('id'))->limit(200)->get()->each(
            fn (self $one) => $one->end(! Server::query()->whereKey($one->server_id)->exists() ? 'server' : (! User::query()->whereKey($one->user_id)->exists() ? 'person' : 'time')),
        );
    }

    /** @return Builder<self> still to be deleted there, also those the panel no longer asks for by itself */
    public static function open(): Builder
    {
        return self::query()->whereNotNull('ended_at');
    }

    /** @return Builder<self> those to be asked for now */
    public static function due(): Builder
    {
        return self::open()->whereNull('given_up_at')->where(fn (Builder $all) => $all->whereNull('next_at')->orWhere('next_at', '<=', now()));
    }

    /** They asked for a pause, or did not answer. It stands in the table, because an update of the panel empties the cache. */
    public static function rests(): bool
    {
        return self::query()->where('rest_until', '>', now())->exists();
    }

    /** One go through those that are due. Nobody waits for it. */
    public static function ask(McLogs $outside): void
    {
        $until = microtime(true) + self::SECONDS;
        // Whoever was asked for longest ago comes first, so logs that are refused never keep the others from their turn.
        foreach (self::due()->orderByRaw('case when tried_at is null then 0 else 1 end')->orderBy('tried_at')->orderBy('id')->limit(self::MOST)->pluck('id') as $id) {
            if (microtime(true) > $until || self::rests()) {
                return;
            }
            self::due()->find($id)?->forget($outside, 4);
        }
    }

    /** One try. The row, and with it the key, goes only when the log is gone there. */
    public function forget(McLogs $outside, int $seconds): bool
    {
        $lock = Cache::lock("logs:sent:$this->id", 60);
        if (! $lock->get()) {
            return false;
        }
        try {
            // Before the question: a try that is cut off still goes to the end of the row.
            $this->update(['first_try_at' => $this->first_try_at ?? now(), 'tried_at' => now()]);
            [$how, $rest] = $outside->delete($this, $seconds);
            if ($how === 'gone') {
                return (bool) $this->delete();
            }
            if ($how === 'away') {
                $this->update(['rest_until' => now()->addSeconds($rest), 'next_at' => now()->addSeconds($rest)]);
            } else {
                // After an hour, two, four, and at last once a day.
                $this->update(['tries' => $this->tries + 1, 'next_at' => now()->addHours(min(24, 2 ** min($this->tries, 5)))]);
            }
            if ($this->given_up_at === null && (($this->tries >= self::REFUSALS && $this->first_try_at->isBefore(now()->subDays(self::DAYS))) || $this->first_try_at->isBefore(now()->subDays(self::SILENT_DAYS)))) {
                $this->giveUp();
            }
        } finally {
            $lock->release();
        }

        return false;
    }

    /** The row and the key stay, so an administrator can still try. Those it concerns are told. */
    private function giveUp(): void
    {
        $this->update(['given_up_at' => now()]);
        $link = $this->address['link'];
        Log::warning("Logs: mclo.gs did not delete a shared log, although it was asked again and again. It still lies there: $link", ['server' => $this->server, 'refused' => $this->tries]);
        rescue(function () use ($link): void {
            $people = User::query()->where('root_admin', true)->orderBy('id')->limit(20)->get()->push(User::query()->find($this->user_id))->filter()->unique('id');
            foreach ($people as $user) {
                $user->notify((new StillThere($this->path, $link))->locale((string) $user->language));
            }
        });
    }

    /** @return array<string, mixed> */
    public function shown(): array
    {
        return ['id' => $this->id, 'path' => $this->path, 'server' => $this->server, 'by' => $this->by, 'link' => $this->address['link'], 'reason' => $this->reason, 'since' => $this->ended_at?->toIso8601ZuluString(),
            'tried' => $this->tried_at?->toIso8601ZuluString(), 'left' => $this->given_up_at !== null];
    }
}
