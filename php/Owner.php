<?php

declare(strict_types=1);

namespace Logs;

use Closure;
use Pterodactyl\Facades\Extensions;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;
use Pterodactyl\Services\Extensions\ExtensionSettingDefinition as Setting;

/** What the owner of the panel decided, and what a person may do. */
final class Owner
{
    /** @var array<string, mixed> */
    private const array DEFAULTS = ['places' => [], 'megabytes' => 1024, 'hint' => true, 'repairs' => true, 'own_rules' => '', 'share_on' => true, 'share_days' => 30, 'mclogs' => false];

    /** @return list<Setting> */
    public static function form(): array
    {
        $say = fn (string $key): string => (string) trans("ext-logs::settings.$key");
        $make = fn (string $key, array $rules): Setting => Setting::make($key, $key, self::DEFAULTS[$key], $rules)->label($say($key))->help($say("{$key}_help"));

        return [
            $make('places', ['array'])->list(['max:500', function (string $field, mixed $value, Closure $fail) use ($say): void {
                if (is_string($value) && trim($value) !== '' && ($why = self::unfitPlace($value)) !== null) {
                    $fail(str_replace(':line', $value, $say($why)));
                }
            }], 100),
            $make('megabytes', ['integer', 'min:1', 'max:20480'])->field('number'),
            $make('hint', ['boolean'])->field('toggle'),
            $make('repairs', ['boolean'])->field('toggle'),
            $make('own_rules', [function (string $field, mixed $value, Closure $fail): void {
                try {
                    Known::read((string) $value);
                } catch (Unfit $problem) {
                    $fail($problem->getMessage());
                }
            }])->textarea(100_000),
            $make('share_on', ['boolean'])->field('toggle'),
            $make('share_days', ['integer', 'min:1', 'max:365'])->field('number'),
            $make('mclogs', ['boolean'])->field('toggle'),
        ];
    }

    public static function get(string $key): mixed
    {
        return Extensions::settings('logs')->get($key, self::DEFAULTS[$key]) ?? self::DEFAULTS[$key];
    }

    public static function number(string $key): int
    {
        return max(1, (int) self::get($key));
    }

    /** How many links one server may have open at a time: 50 is what the extension allows at all. 0: no new links. */
    public static function links(Server $server): int
    {
        return Allowed::open($server) && self::get('share_on') ? max(0, min(50, (int) Allowed::limit($server, 'links', 50))) : 0;
    }

    /** The longest a new link may last, in days: the stricter of the panel's setting and the plan. */
    public static function days(Server $server): int
    {
        $plan = max(0, (int) Allowed::limit($server, 'days', 0));

        return $plan > 0 ? min($plan, self::number('share_days')) : self::number('share_days');
    }

    public static function mclogs(Server $server): bool
    {
        return (bool) self::get('mclogs') && (bool) Allowed::limit($server, 'outside', true);
    }

    /**
     * Places the owner added: "Name of an egg: folder/*.log, other.txt", or `*` for every egg.
     *
     * @return list<string>
     */
    public static function patterns(Server $server): array
    {
        $patterns = [];
        foreach ((array) self::get('places') as $line) {
            [$egg, $rest] = array_pad(explode(':', (string) $line, 2), 2, '');
            if (trim($egg) === '*' || mb_strtolower(trim($egg)) === mb_strtolower((string) $server->egg?->name)) {
                $patterns = [...$patterns, ...self::split($rest)];
            }
        }

        return $patterns;
    }

    /** @return list<array<string, mixed>> */
    public static function rules(): array
    {
        try {
            return Known::read((string) self::get('own_rules'), false);
        } catch (Unfit) {
            return [];   // written past the form, for example into the database
        }
    }

    /**
     * What the console page has to know before it asks anything. Null, and so nothing at all in the panel's answer, as long as the owner changed nothing.
     *
     * @return array{hint: bool, words: list<string>}|null
     */
    public static function along(User $user, Server $server): ?array
    {
        $hint = (bool) self::get('hint');
        if ($hint && trim((string) self::get('own_rules')) === '' || ! array_all(['file.read', 'file.read-content'], fn (string $right): bool => $user->can($right, $server))) {
            return null;
        }
        $words = $hint ? array_merge(...array_column(array_filter(self::rules(), fn (array $rule): bool => $rule['level'] !== 'hint'), 'has'), ...[[]]) : [];

        return ['hint' => $hint, 'words' => array_slice(array_values(array_unique(array_map(fn (string $word): string => mb_substr($word, 0, 200), $words))), 0, 300)];
    }

    /** @param string ...$rights all of them are needed */
    public static function need(User $user, Server $server, string ...$rights): void
    {
        abort_unless(array_all($rights, fn (string $right): bool => $user->can($right, $server)), 403, self::say('not_allowed'));
    }

    /** Sharing needs the right to read what is shared as well. */
    public static function shares(User $user, Server $server): bool
    {
        return array_all(['file.read', 'file.read-content', 'ext.logs.share'], fn (string $right): bool => $user->can($right, $server));
    }

    /** @param array<string, string|int> $values */
    public static function say(string $key, array $values = []): string
    {
        return (string) trans("ext-logs::server.$key", $values);
    }

    private static function unfitPlace(string $line): ?string
    {
        [$egg, $rest] = array_pad(explode(':', $line, 2), 2, '');
        $patterns = self::split($rest);
        if ($patterns === [] || trim($egg) === '') {
            return 'places_shape';
        }
        // Only logs: a pattern has to name an ending, so nobody opens every file by accident.
        if (! array_all($patterns, fn (string $one): bool => ! str_contains($one, '..') && preg_match('~\.(?:log|txt|gz|out|err|json|csv)(?:\.[*?\d]+)?$~i', $one) === 1 && preg_match('~[\w]~', (string) strrchr("/$one", '/')) === 1)) {
            return 'places_ending';
        }

        return trim($egg) === '*' || Egg::query()->where('name', trim($egg))->exists() ? null : 'places_egg';
    }

    /** @return list<string> */
    private static function split(string $rest): array
    {
        return array_values(array_filter(array_map(fn (string $one): string => trim(trim($one), '/'), explode(',', $rest)), fn (string $one): bool => $one !== ''));
    }
}
