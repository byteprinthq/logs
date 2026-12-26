<?php

declare(strict_types=1);

namespace Logs;

use Pterodactyl\Contracts\Servers\ReadsServerLogs;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;
use Throwable;

/**
 * For other extensions of the panel, such as Helper: what the rules find on a server, with the rights of the person who asks.
 *
 *     if (Extensions::isAvailable('logs') && class_exists(\Logs\Findings::class)) {
 *         $found = \Logs\Findings::of($server, $user);
 *     }
 *
 * This class and what it answers stay as they are within version 1.
 */
final class Findings
{
    /** @return list<array{id: string, level: string, title: string, do: string, path: string, line: string, cause: string|null, times: int}> the heaviest first, none when the person may not read logs */
    public static function of(Server $server, User $user, int $most = 5): array
    {
        if (! Allowed::open($server) || ! array_all(['file.read', 'file.read-content'], fn (string $right): bool => $user->can($right, $server))) {
            return [];
        }
        $known = new Known(Owner::rules());
        $reader = new Reader($server, $user);
        $found = [];
        foreach (app(Finder::class)->newest($server) as $path) {
            try {
                $found = [...$found, ...$known->find($reader->ends($path))];
            } catch (Throwable) {
                continue;   // the other places may still tell
            }
        }
        if ($user->can('websocket.connect', $server)) {
            try {
                $found = [...$found, ...array_map(fn (array $one): array => ['path' => 'console'] + $one, $known->find([$reader->console(app(ReadsServerLogs::class))]))];
            } catch (Throwable) {
                // off, or the node is away
            }
        }

        return array_map(fn (array $one): array => array_intersect_key($one, ['id' => 0, 'level' => 0, 'title' => 0, 'do' => 0, 'path' => 0, 'line' => 0, 'cause' => 0, 'times' => 0]), array_slice(self::once($found), 0, $most));
    }

    /**
     * The same thing in the log and in the console is one thing. The heaviest first, and of those what the last run says.
     *
     * @param  list<array<string, mixed>>  $found
     * @return list<array<string, mixed>>
     */
    public static function once(array $found): array
    {
        // Minecraft writes FAILED TO BIND TO PORT for an address this machine does not have, too. Then the port is not taken.
        if (in_array('address-wrong', array_column($found, 'id'), true)) {
            $found = array_values(array_filter($found, fn (array $one): bool => $one['id'] !== 'port-taken' || ! str_contains((string) ($one['line'] ?? ''), 'FAILED TO BIND')));
        }
        $kept = [];
        foreach ($found as $one) {
            $kept[$one['title']] ??= $one;
        }
        // The console is the last run. A log may be from the one before, when the program did not get as far as writing one.
        $last = array_column(array_filter($found, fn (array $one): bool => ($one['path'] ?? '') === 'console'), 'title', 'title');
        $order = ['stop' => 0, 'problem' => 1, 'hint' => 2];
        $kept = array_values($kept);
        usort($kept, fn (array $a, array $b): int => [$order[$a['level']], ! isset($last[$a['title']])] <=> [$order[$b['level']], ! isset($last[$b['title']])]);

        return array_slice($kept, 0, 12);
    }
}
