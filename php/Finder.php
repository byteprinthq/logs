<?php

declare(strict_types=1);

namespace Logs;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Pterodactyl\Contracts\Files\ListsDirectories;
use Pterodactyl\Models\Server;

/** Finds the log files of a server by the places games are known to use. It only opens folders that it has seen in the list of the folder above. */
final readonly class Finder
{
    private const int FOLDERS = 40;

    private const int FILES = 500;

    public function __construct(private ListsDirectories $folders) {}

    /** @return list<array{path: string, size: int, at: string, kind: string}> newest first */
    public function all(Server $server, bool $fresh = false): array
    {
        $key = "logs:files:$server->id";
        if ($fresh) {
            Cache::forget($key);
        }

        return Cache::remember($key, 8, fn (): array => $this->walk($server));
    }

    /** @return list<string> the newest log, and the crash report that belongs to it */
    public function newest(Server $server): array
    {
        $files = $this->all($server);
        $log = array_find($files, fn (array $file): bool => $file['kind'] === 'log' && $file['size'] > 0);
        // An old crash says nothing about today.
        $crash = array_find($files, fn (array $file): bool => $file['kind'] === 'crash' && ($log === null || strtotime($file['at']) > strtotime($log['at']) - 600));

        return array_values(array_filter([$log['path'] ?? null, $crash['path'] ?? null]));
    }

    /** What kind of log a path is, or null when it is none: only logs are read and shared here, never other files. */
    public static function kind(Server $server, string $path): ?string
    {
        if ($path === '' || str_starts_with($path, '.trash/') || Hidden::of($server)->has($path)) {
            return null;
        }
        $places = self::places($server);

        return Path::any($path, $places['crashes']) ? 'crash' : (Path::any($path, $places['logs']) ? 'log' : null);
    }

    /** Why a path cannot be opened. Capitals matter on the node, and folders are divided by "/": then the right name is told. */
    public function missing(Server $server, string $given, string $word = 'gone'): Refused
    {
        $wanted = mb_strtolower(Path::clean(str_replace('\\', '/', $given)));
        $right = array_find($this->all($server), fn (array $file): bool => mb_strtolower($file['path']) === $wanted);

        return $right === null || $right['path'] === $given ? new Refused($word, 404) : new Refused('other_name', 404, ['file' => $right['path']]);
    }

    /** Games of the Quake family and FiveM write colours as ^1 to ^9. Elsewhere that is a number: 10^7. */
    public static function carets(Server $server): bool
    {
        $about = [(string) $server->egg?->name, (string) $server->startup, (string) $server->image];

        return preg_match('~fivem|redm\b|fxserver|quake|xonotic|openarena|urban ?terror|warfork|warsow|call of duty|\bcod\d|jedi academy|jedi outcast|jk2|\bet ?legacy|wolfenstein|tremulous|unvanquished~i', implode("\n", $about)) === 1;
    }

    /** @return array{logs: list<string>, crashes: list<string>} */
    private static function places(Server $server): array
    {
        static $known = null;
        $known ??= json_decode((string) file_get_contents(__DIR__.'/../data/places.json'), true);

        return ['logs' => [...$known['logs'], ...Owner::patterns($server)], 'crashes' => $known['crashes']];
    }

    /** @return list<array{path: string, size: int, at: string, kind: string}> */
    private function walk(Server $server): array
    {
        $patterns = array_merge(...array_values(self::places($server)));
        $files = [];
        $open = [''];
        for ($n = 0; $open !== [] && $n < self::FOLDERS; $n++) {
            $folder = array_shift($open);
            foreach ($this->folders->list($server, '/'.$folder) as $entry) {
                $name = (string) ($entry['name'] ?? '');
                $path = $folder === '' ? $name : "$folder/$name";
                if (! ($entry['file'] ?? true)) {
                    if (! ($entry['symlink'] ?? false) && array_any($patterns, fn (string $pattern): bool => Path::leads($path, $pattern))) {
                        $open[] = $path;
                    }
                } elseif (! ($entry['symlink'] ?? false) && ($kind = self::kind($server, $path)) !== null) {
                    $files[] = ['path' => $path, 'size' => (int) ($entry['size'] ?? 0), 'at' => CarbonImmutable::parse($entry['modified'] ?? 'now')->utc()->toIso8601ZuluString(), 'kind' => $kind];
                }
            }
        }
        usort($files, fn (array $a, array $b): int => [$b['at'], $a['path']] <=> [$a['at'], $b['path']]);

        return array_slice($files, 0, self::FILES);
    }
}
