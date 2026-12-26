<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;

/**
 * A repair somebody pressed. `state`: running (the answer of the node is missing), done, undone.
 *
 * @property int $id
 * @property int $server_id
 * @property int|null $user_id
 * @property string $kind
 * @property string $rule
 * @property array<string, mixed> $data
 * @property string|null $copy
 * @property string $state
 * @property Carbon $created_at
 */
final class Repair extends Model
{
    /** So long there is a way back. */
    public const int DAYS = 30;

    /** What a press needs besides the rights to see logs: the same as doing it by hand in the panel. */
    private const array RIGHTS = [
        'aside' => ['file.read', 'file.update'],
        'mode' => ['file.read', 'file.update'],
        'text' => ['file.read', 'file.read-content', 'file.update'],
        'image' => ['startup.docker-image'],
    ];

    protected $table = 'logsx_repairs';

    protected $guarded = [];

    protected $casts = ['data' => 'encrypted:array', 'copy' => 'encrypted'];

    public static function may(User $user, Server $server, string $kind): bool
    {
        return array_all(self::RIGHTS[$kind] ?? ['nobody'], fn (string $right): bool => $user->can($right, $server));
    }

    public static function offered(Server $server): bool
    {
        return (bool) Owner::get('repairs') && Allowed::open($server) && (bool) Allowed::limit($server, 'repairs', true);
    }

    /** @return array<string, mixed> */
    public function shown(User $user, Server $server): array
    {
        return ['id' => $this->id, 'state' => $this->state, 'at' => $this->created_at->utc()->toIso8601ZuluString(),
            'by' => $this->user_id === null ? null : User::query()->whereKey($this->user_id)->value('username'),
            'back' => $this->state !== 'undone' && self::may($user, $server, $this->kind)] + Workshop::shown($this->kind, $this->data);
    }
}
