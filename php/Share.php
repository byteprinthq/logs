<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;

/**
 * A cleaned log: first a preview only the person who made it can use, then a page for guests, or a text at mclo.gs.
 *
 * @property int $id
 * @property int $server_id
 * @property int|null $user_id
 * @property string $path
 * @property string|null $hash
 * @property array{link?: string, id?: string, token?: string}|null $address
 * @property string $text
 * @property int $lines
 * @property int $size
 * @property array<string, int> $counts
 * @property \Carbon\CarbonImmutable|null $ends_at
 * @property \Carbon\CarbonImmutable $created_at
 */
final class Share extends Model
{
    public const null UPDATED_AT = null;

    protected $table = 'logsx_shares';

    protected $guarded = [];

    protected $hidden = ['text', 'hash', 'address'];

    protected function casts(): array
    {
        return ['address' => 'encrypted:array', 'counts' => 'array', 'ends_at' => 'immutable_datetime', 'created_at' => 'immutable_datetime', 'lines' => 'integer', 'size' => 'integer'];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Server, $this> */
    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class);
    }

    /** Whether the person who made it may still share logs of this server. */
    public function allowed(): bool
    {
        return $this->user !== null && $this->server !== null && Owner::shares($this->user, $this->server);
    }

    /** Over for good, also here. What lies at mclo.gs is deleted there with the key in the row that is given back. */
    public function finish(string $reason): ?Sent
    {
        return DB::transaction(function () use ($reason): ?Sent {
            $sent = isset($this->address['id']) ? Sent::of($this)?->end($reason) : null;
            $this->delete();

            return $sent;
        });
    }

    /**
     * One at a time: two presses at once, or a press and the cleaning.
     *
     * @template T
     *
     * @param  callable(): T  $work
     * @return T
     */
    public static function alone(int $id, callable $work): mixed
    {
        try {
            return Cache::lock("logs:share:$id", 60)->block(30, $work);
        } catch (\Illuminate\Contracts\Cache\LockTimeoutException) {
            throw new Refused('busy_share', 429);
        }
    }

    public function plain(): string
    {
        return (string) gzdecode($this->text);
    }

    /** Gives it an address nobody can guess and starts its time. */
    public function open(int $hours): void
    {
        $key = Str::random(43);
        $this->update(['hash' => hash('sha256', $key), 'address' => ['link' => url("/extensions/logs/$key")], 'ends_at' => now()->addHours($hours)]);
    }

    /** Rests while the server is suspended, and ends when the person who made it may no longer share. Looking changes nothing: the row is removed by `logs:clean`. */
    public static function at(string $key): ?self
    {
        $share = self::query()->where('hash', hash('sha256', $key))->where('ends_at', '>', now())->first();

        return $share !== null && $share->allowed() && ! $share->server->isSuspended() ? $share : null;
    }

    /** @return array<string, mixed> */
    public function shown(): array
    {
        return ['id' => $this->id, 'path' => $this->path, 'lines' => $this->lines, 'size' => $this->size, 'by' => $this->user?->username, 'link' => $this->address['link'] ?? '',
            'outside' => isset($this->address['id']), 'stays' => isset($this->address['id']) && ($this->address['token'] ?? '') === '', 'at' => $this->created_at->toIso8601ZuluString(), 'until' => $this->ends_at?->toIso8601ZuluString()];
    }
}
