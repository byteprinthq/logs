<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Crypt;
use Pterodactyl\Contracts\Files\ChangesFilePermissions;
use Pterodactyl\Contracts\Files\ReadsFileContents;
use Pterodactyl\Contracts\Files\RenamesFiles;
use Pterodactyl\Contracts\Files\WritesFileContents;
use Pterodactyl\Contracts\Servers\UpdatesServerDockerImage;
use Pterodactyl\Exceptions\Http\Connection\DaemonConnectionException;
use Pterodactyl\Facades\Activity;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;
use Pterodactyl\Services\Daemon\DaemonConnection;
use Throwable;

/**
 * Repairs that are certain and can be taken back. A plan is made here from the log and from what lies on the server, shown to the person, and
 * comes back sealed with the press, so that exactly what was seen is done. Nothing is done when anything is different from what was seen.
 */
final readonly class Workshop
{
    /** A plan is worth its press for so long, in seconds. */
    private const int LASTS = 3600;

    public function __construct(private Server $server, private User $user) {}

    /**
     * What can be done about a finding. More than one: the person chooses.
     *
     * @param  array<string, mixed>  $found
     * @return list<array<string, mixed>>
     */
    public function plans(array $found): array
    {
        $values = $found['values'] ?? [];
        try {
            $plans = match ($found['id']) {
                'plugin-twice' => $this->twice($values),
                'java-old', 'java-need', 'mod-java' => $this->image((int) ($values['need'] ?? 0), true),
                'java-new' => $this->image((int) ($values['need'] ?? 0), false),
                'address-wrong' => $this->text('ip', 'server.properties'),
                'config-broken' => $this->text('tabs', (string) ($values['file'] ?? '')),
                'java-flag' => $this->text('flag', 'user_jvm_args.txt', (string) ($values['flag'] ?? '')),
                'script-lines' => $this->text('ends', (string) ($values['file'] ?? '')),
                'json-broken' => $this->text('comma', (string) ($values['file'] ?? '')),
                'no-rights' => $this->mode((string) ($found['line'] ?? ''), (string) ($values['file'] ?? '')),
                default => [],
            };
        } catch (DaemonConnectionException) {
            return [];   // the finding is said all the same
        }

        return array_map(fn (array $plan): array => ['key' => $this->seal(['rule' => $found['id']] + array_diff_key($plan, ['lines' => 0, 'more' => 0]))] + self::shown($plan['kind'], $plan), $plans);
    }

    public function press(string $key): Repair
    {
        $plan = $this->unseal($key);

        return $this->alone($plan['kind'], function () use ($plan): Repair {
            [$is, $bytes] = $this->look($plan);
            if ($is !== 'was') {
                throw new Refused($is === 'will' ? 'repair_twice' : 'repair_changed', 409);
            }
            $will = null;
            if ($plan['kind'] === 'text') {
                $will = Mend::text($plan['what'], (string) $bytes, $plan['flag']);
                if ($will === null || hash('sha256', $will) !== $plan['will']) {
                    throw new Refused('repair_changed', 409);
                }
                $plan += Mend::difference((string) $bytes, $will);
            }
            // The copy first: without it nothing is written.
            $repair = Repair::query()->create(['server_id' => $this->server->id, 'user_id' => $this->user->id, 'kind' => $plan['kind'], 'rule' => $plan['rule'], 'data' => $plan, 'copy' => $bytes === null ? null : base64_encode($bytes), 'state' => 'running']);
            $this->turn($repair, 'done', fn () => $this->carry($plan, true, $will), fn () => $repair->delete());
            Activity::event('server:logs.repaired')->subject($this->server)->property(['what' => self::about($plan)])->log();

            return $repair;
        });
    }

    public function back(int $id): Repair
    {
        $find = fn (): Repair => Repair::query()->where('server_id', $this->server->id)->find($id) ?? throw new Refused('repair_gone', 404);

        return $this->alone($find()->kind, function () use ($find): Repair {
            $repair = $find();
            $plan = $repair->data;
            if ($repair->state === 'undone') {
                throw new Refused('repair_undone', 409);
            }
            [$is] = $this->look($plan, true);
            if ($is === 'was') {
                // The connection broke before anything happened, or somebody took it back by hand.
                $repair->forceFill(['state' => 'undone', 'copy' => null])->save();

                return $repair;
            }
            $copy = $repair->copy === null ? null : base64_decode($repair->copy, true);
            if ($is !== 'will' || $plan['kind'] === 'text' && (! is_string($copy) || hash('sha256', $copy) !== $plan['was'])) {
                throw new Refused('repair_moved', 409);
            }
            $this->turn($repair, 'undone', fn () => $this->carry($plan, false, $copy), fn () => null);
            $repair->forceFill(['copy' => null])->save();
            Activity::event('server:logs.restored')->subject($this->server)->property(['what' => self::about($plan)])->log();

            return $repair;
        });
    }

    /**
     * What the page shows of a plan or of a repair. No hashes, nothing a press depends on.
     *
     * @param  array<string, mixed>  $plan
     * @return array<string, mixed>
     */
    public static function shown(string $kind, array $plan): array
    {
        return ['kind' => $kind, 'what' => $plan['what'] ?? null, 'path' => $plan['path'] ?? null, 'to' => $plan['to'] ?? null, 'from' => $plan['from'] ?? null,
            'other' => $plan['other'] ?? null, 'lines' => $plan['lines'] ?? [], 'more' => $plan['more'] ?? 0];
    }

    /** @param array<string, string> $values */
    private function twice(array $values): array
    {
        if (! Repair::may($this->user, $this->server, 'aside')) {
            return [];
        }
        $paths = [];
        foreach (['first', 'second'] as $which) {
            $given = (string) ($values[$which] ?? '');
            $path = $this->path(str_contains($given, '/') ? $given : "plugins/$given");
            if ($path === null || preg_match('~^plugins/[^/]+\.jar$~iD', $path) !== 1) {
                return [];
            }
            $paths[] = $path;
        }
        if ($paths[0] === $paths[1]) {
            return [];
        }
        $here = $this->folder('plugins');
        $plans = [];
        foreach ($paths as $n => $path) {
            $entry = $here[Path::name($path)] ?? null;
            $other = $here[Path::name($paths[1 - $n])] ?? null;
            // Both have to be there, otherwise the fault is over.
            if ($entry === null || $other === null) {
                return [];
            }
            $to = Path::name($path).'.off';
            for ($try = 2; isset($here[$to]); $try++) {
                $to = Path::name($path).".off$try";
            }
            $plans[] = ['kind' => 'aside', 'path' => $path, 'to' => "plugins/$to", 'other' => $paths[1 - $n], 'size' => $entry['size'], 'at' => $entry['at']];
        }
        // The older one first: that is mostly the one to go.
        usort($plans, fn (array $a, array $b): int => $a['at'] <=> $b['at']);

        return $plans;
    }

    /** Another of the images the egg offers, with the Java that is needed. */
    private function image(int $need, bool $atLeast): array
    {
        $egg = $this->server->egg;
        $offers = array_filter((array) ($egg?->docker_images ?? []), is_string(...));
        // The panel's own rule: an image an administrator chose by hand is not changed by anybody else.
        if ($need < 6 || $need > 99 || ! in_array($this->server->image, $offers, true) || ! Repair::may($this->user, $this->server, 'image')) {
            return [];
        }
        $java = fn (string $image): ?int => preg_match('~java[_-]?(\d{1,2})(?!\d)~i', $image, $found) === 1 ? (int) $found[1] : null;
        $kind = fn (string $image): string => (string) preg_replace('~(java[_-]?)\d{1,2}~i', '$1', $image);
        $best = null;
        foreach ($offers as $label => $image) {
            $version = $java($image);
            if ($version === null || $image === $this->server->image || ($atLeast ? $version < $need : $version > $need)) {
                continue;
            }
            // As near as possible to what is needed, and of the same family as the image that runs now.
            $rank = [abs($version - $need), $kind($image) === $kind($this->server->image) ? 0 : 1];
            if ($best === null || $rank < $best[0]) {
                $best = [$rank, $image, is_string($label) ? $label : $image];
            }
        }

        return $best === null ? [] : [['kind' => 'image', 'from' => $this->server->image, 'to' => $best[1], 'other' => $best[2]]];
    }

    private function text(string $what, string $given, string $flag = ''): array
    {
        $path = $this->path($given);
        if ($path === null || ! Repair::may($this->user, $this->server, 'text')) {
            return [];
        }
        $was = $this->bytes($path);
        $will = $was === null ? null : Mend::text($what, $was, $flag);

        return $will === null ? [] : [['kind' => 'text', 'what' => $what, 'path' => $path, 'flag' => $flag, 'was' => hash('sha256', $was), 'will' => hash('sha256', $will)] + Mend::difference($was, $will)];
    }

    /** Only for the program the shell was told to start: everything else that is denied may be denied for a reason. */
    private function mode(string $line, string $given): array
    {
        $path = preg_match('~^\S*sh: line \d+: \S+: Permission denied$~', $line) === 1 ? $this->path($given) : null;
        if ($path === null || ! Repair::may($this->user, $this->server, 'mode')) {
            return [];
        }
        $mode = $this->folder(self::folderOf($path))[Path::name($path)]['mode'] ?? null;
        if ($mode === null || (octdec($mode) & 0o100) !== 0) {
            return [];
        }

        return [['kind' => 'mode', 'path' => $path, 'from' => $mode, 'to' => sprintf('%03o', octdec($mode) | 0o111)]];
    }

    /**
     * Whether the server is as it was before the repair, as it is after it, or different.
     *
     * @param  array<string, mixed>  $plan
     * @return array{0: string, 1: string|null}
     */
    private function look(array $plan, bool $back = false): array
    {
        try {
            return match ($plan['kind']) {
                'image' => [self::which($this->server->fresh()?->image, $plan['from'], $plan['to']), null],
                'mode' => [self::which($this->folder(self::folderOf($plan['path']))[Path::name($plan['path'])]['mode'] ?? null, $plan['from'], $plan['to']), null],
                'aside' => [$this->where($plan, $back), null],
                'text' => (function () use ($plan): array {
                    $now = $this->bytes($plan['path']);

                    return [$now === null ? 'other' : self::which(hash('sha256', $now), $plan['was'], $plan['will']), $now];
                })(),
            };
        } catch (DaemonConnectionException) {
            throw new Refused('repair_away', 503);
        }
    }

    /**
     * The one that stays has to be there, too: an old page that still offers both must not take both away.
     *
     * @param  array<string, mixed>  $plan
     */
    private function where(array $plan, bool $back): string
    {
        $here = $this->folder(self::folderOf($plan['path']));
        $same = fn (string $path): bool => ($here[Path::name($path)]['size'] ?? null) === $plan['size'];
        [$old, $new] = [isset($here[Path::name($plan['path'])]), isset($here[Path::name($plan['to'])])];

        return match (true) {
            $old && ! $new && $same($plan['path']) => $back || isset($here[Path::name($plan['other'])]) ? 'was' : 'other',
            $new && ! $old && $same($plan['to']) => 'will',
            default => 'other',
        };
    }

    private static function which(?string $now, string $was, string $will): string
    {
        return $now === $was ? 'was' : ($now === $will ? 'will' : 'other');
    }

    /** @param array<string, mixed> $plan */
    private function carry(array $plan, bool $there, ?string $bytes): void
    {
        $folder = '/'.self::folderOf($plan['path'] ?? '');
        $name = fn (string $path): string => Path::name($path);
        match ($plan['kind']) {
            'image' => app(UpdatesServerDockerImage::class)->update($this->server, $this->offered($there ? $plan['to'] : $plan['from'])),
            'aside' => app(RenamesFiles::class)->rename($this->server, $folder, [$there ? ['from' => $name($plan['path']), 'to' => $name($plan['to'])] : ['from' => $name($plan['to']), 'to' => $name($plan['path'])]]),
            'mode' => app(ChangesFilePermissions::class)->change($this->server, $folder, [['file' => $name($plan['path']), 'mode' => $there ? $plan['to'] : $plan['from']]]),
            'text' => app(WritesFileContents::class)->write($this->server, '/'.$plan['path'], (string) $bytes),
        };
    }

    /** The egg may have changed since the plan was made. */
    private function offered(string $image): string
    {
        $offers = (array) ($this->server->egg?->docker_images ?? []);
        if (! in_array($image, $offers, true) || ! in_array($this->server->image, $offers, true)) {
            throw new Refused('repair_image', 409);
        }

        return $image;
    }

    /**
     * @param  callable(): mixed  $do
     * @param  callable(): mixed  $nothing  when it surely did not happen
     */
    private function turn(Repair $repair, string $state, callable $do, callable $nothing): void
    {
        try {
            $do();
        } catch (Refused $no) {
            $nothing();
            throw $no;
        } catch (DaemonConnectionException $no) {
            if ($no->getStatusCode() >= 400 && $no->getStatusCode() < 500) {
                $nothing();
                throw new Refused('repair_refused', 409);
            }
            throw new Refused('repair_unclear', 502);
        } catch (Throwable $no) {
            report($no);
            throw new Refused('repair_unclear', 502);
        }
        $repair->forceFill(['state' => $state])->save();
    }

    /** @param callable(): Repair $do */
    private function alone(string $kind, callable $do): Repair
    {
        abort_unless(Repair::may($this->user, $this->server, $kind), 403, Owner::say('not_allowed'));
        $lock = Others::lock($this->server);
        try {
            $lock->block(10);
        } catch (LockTimeoutException) {
            throw new Refused('repair_busy', 409);
        }
        try {
            if (Others::atWork($this->server)) {
                throw new Refused('repair_others', 409);
            }

            return $do();
        } finally {
            $lock->release();
        }
    }

    /** A path from a log, as a path of this server. Null when it leads elsewhere or is hidden from people. */
    private function path(string $given): ?string
    {
        if ($given === '' || str_contains($given, '..') || preg_match('~[\x00-\x1f\\\\]~', $given) === 1) {
            return null;
        }
        $given = preg_replace('~^(?:/home/container/|\./)~', '', $given) ?? '';
        if ($given === '' || $given[0] === '/') {
            return null;
        }
        $path = Path::clean($given);

        return $path === '' || Hidden::of($this->server)->has($path) ? null : $path;
    }

    private static function folderOf(string $path): string
    {
        $cut = strrpos($path, '/');

        return $cut === false ? '' : substr($path, 0, $cut);
    }

    /** @return array<string, array{size: int, mode: string|null, at: string}> the files of a folder, by name */
    private function folder(string $folder): array
    {
        $answer = DaemonConnection::forNode($this->server->node)->request('GET', "/api/servers/{$this->server->uuid}/files/list-directory", ['query' => ['directory' => "/$folder"]]);
        $list = json_decode($answer->body(), true, 16);
        $files = [];
        foreach (is_array($list) ? $list : [] as $entry) {
            if (is_array($entry) && is_string($entry['name'] ?? null) && ($entry['file'] ?? false) === true && ($entry['symlink'] ?? false) === false) {
                $files[$entry['name']] = ['size' => (int) ($entry['size'] ?? 0), 'mode' => preg_match('~^[0-7]{3}$~D', (string) ($entry['mode_bits'] ?? '')) === 1 ? (string) $entry['mode_bits'] : null, 'at' => (string) ($entry['modified'] ?? '')];
            }
        }

        return $files;
    }

    /** Whether a file of this name is there, and no folder or link. */
    public function has(string $path): bool
    {
        try {
            return isset($this->folder(self::folderOf($path))[Path::name($path)]);
        } catch (DaemonConnectionException $no) {
            // What the node says to a folder that is not there. Silence is something else.
            return $no->getStatusCode() < 502 ? false : throw $no;
        }
    }

    private function bytes(string $path): ?string
    {
        $file = $this->folder(self::folderOf($path))[Path::name($path)] ?? null;

        return $file === null || $file['size'] > Mend::LARGEST ? null : app(ReadsFileContents::class)->read($this->server, "/$path", Mend::LARGEST);
    }

    /** @param array<string, mixed> $plan */
    private static function about(array $plan): string
    {
        return (string) ($plan['path'] ?? $plan['to'] ?? '');
    }

    /** @param array<string, mixed> $plan */
    private function seal(array $plan): string
    {
        return Crypt::encryptString((string) json_encode(['server' => $this->server->id, 'user' => $this->user->id, 'until' => time() + self::LASTS, 'plan' => $plan], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
    }

    /** @return array<string, mixed> */
    private function unseal(string $key): array
    {
        try {
            $sealed = json_decode(Crypt::decryptString($key), true, 16, JSON_THROW_ON_ERROR);
        } catch (Throwable) {
            throw new Refused('repair_old', 409);
        }
        if (! is_array($sealed) || ($sealed['server'] ?? null) !== $this->server->id || ($sealed['user'] ?? null) !== $this->user->id || ($sealed['until'] ?? 0) < time() || ! is_array($sealed['plan'] ?? null) || ! isset($sealed['plan']['kind'], $sealed['plan']['rule'])) {
            throw new Refused('repair_old', 409);
        }

        return $sealed['plan'];
    }
}
