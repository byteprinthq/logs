<?php

declare(strict_types=1);

namespace Logs;

use Carbon\CarbonImmutable;
use Pterodactyl\Contracts\Servers\ReadsServerState;
use Pterodactyl\Models\Server;
use Throwable;

/**
 * How the server is, in one sentence with its reasons: what was seen, since when, and what is not known. No number is made up for it.
 * The page has the words, this only says which of them are true.
 */
final readonly class State
{
    public function __construct(private Server $server) {}

    /**
     * @param  list<array<string, mixed>>  $found
     * @param  list<array{path: string, whole: bool}>  $looked
     * @param  list<array<string, mixed>>  $runs
     * @param  list<array{path: string, size: int, at: string, kind: string}>  $files
     * @return array<string, mixed>
     */
    public function of(array $found, array $looked, array $runs, array $files, bool $sees): array
    {
        try {
            $now = app(ReadsServerState::class)->read($this->server);
            [$state, $up] = [$now->state, (int) ($now->uptime / 1000)];
        } catch (Throwable) {
            [$state, $up] = [null, 0];
        }

        return self::say($state, $up, $found, $looked, $runs, $files, $sees, CarbonImmutable::now());
    }

    /**
     * @param  string|null  $state  null: the node did not answer
     * @param  int  $up  seconds
     * @return array{word: string, since: string|null, seen: list<array{word: string, value?: string|int, at?: string}>, missing: list<string>}
     */
    public static function say(?string $state, int $up, array $found, array $looked, array $runs, array $files, bool $sees, CarbonImmutable $now): array
    {
        $read = array_column($looked, 'path');
        $log = array_find($files, fn (array $file): bool => $file['kind'] === 'log' && in_array($file['path'], $read, true));
        $crash = array_find($files, fn (array $file): bool => $file['kind'] === 'crash' && in_array($file['path'], $read, true));
        $since = $state === 'running' && $up > 0 ? $now->subSeconds($up) : null;
        $old = $since !== null && $log !== null && CarbonImmutable::parse($log['at'])->isBefore($since->subMinute());
        // What an older run wrote says nothing about the one that runs now.
        $counts = array_filter($found, fn (array $one): bool => $one['level'] !== 'hint' && ! ($old && $one['path'] !== 'console'));
        $stop = array_find($counts, fn (array $one): bool => $one['level'] === 'stop');
        $broke = array_find($runs, fn (array $run): bool => $run['crashed'] || $run['memory'] || ($run['exit'] ?? 0) !== 0);
        $word = match (true) {
            $state === null => 'unknown',
            $state === 'starting' => $stop !== null ? 'starting_but' : 'starting',
            $state === 'stopping' => 'stopping',
            $state === 'running' => $counts === [] ? 'runs' : 'runs_but',
            $stop !== null => 'off_reason',
            $broke !== null || $crash !== null => 'off_crash',
            default => 'off',
        };
        $seen = [];
        if ($log !== null) {
            $seen[] = ['word' => 'log', 'value' => $log['path'], 'at' => $log['at']];
            $run = array_find($runs, fn (array $one): bool => $one['path'] === $log['path']);
            $seen[] = ['word' => 'errors', 'value' => $run['errors'] ?? 0];
            if ($run['ready'] ?? false) {
                $seen[] = ['word' => 'ready'];
            }
        }
        if ($crash !== null) {
            $seen[] = ['word' => 'crash', 'value' => $crash['path'], 'at' => $crash['at']];
        }
        if (($broke['exit'] ?? 0) !== 0) {
            $seen[] = ['word' => 'exit', 'value' => $broke['exit']];
        }
        if (in_array('console', $read, true)) {
            $seen[] = ['word' => 'console'];
        }
        $missing = array_keys(array_filter([
            'node' => $state === null,
            'no_log' => $log === null,
            'part' => array_any($looked, fn (array $one): bool => ! $one['whole'] && $one['path'] !== 'console'),
            'old_log' => $old,
            'no_right' => ! $sees,
            'no_console' => $sees && ! in_array('console', $read, true),
        ]));

        return ['word' => $word, 'since' => $since?->utc()->toIso8601ZuluString(), 'seen' => $seen, 'missing' => $missing];
    }
}
