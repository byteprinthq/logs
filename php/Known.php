<?php

declare(strict_types=1);

namespace Logs;

use JsonException;

/**
 * Recognises known problems by data/rules.json and the rules of the owner. A rule is data: words a line has to hold, and a pattern that proves it.
 * No rule fits: nothing is said.
 */
final class Known
{
    private const array LEVELS = ['stop', 'problem', 'hint'];

    private const int MOST = 12;

    /** Seconds for one check, for all rules of the owner in it, and for one of them. A pattern must not hold a check. */
    private const float SECONDS = 12;

    private const float OWN = 4;

    private const float ONE = 1;

    /** Steps the engine may try in one line. By the measure of the built-in rules this is a lot. */
    private const string STEPS = '100000';

    /** How Wings begins its own lines. The name before "Daemon" is the one the owner gave the panel. */
    private const string DAEMON = '~^(?:container@pterodactyl\~ )?\[[^\[\]]{1,80} Daemon\]:~';

    /** @var list<array<string, mixed>> */
    private array $rules;

    private string $starts;

    private string $ready;

    private string $words;

    /** @var list<array<string, mixed>> */
    private array $always;

    /** @var array<string, true> rules of the owner */
    private array $own;

    /** @var array<string, float> the time each of them took */
    private array $took = [];

    /** @var array<string, true> rules that took too long and are left out */
    public array $slow = [];

    /** The time was over before the last line. */
    public bool $early = false;

    /** @var array{ready: bool, errors: int, exit: int|null, crashed: bool, memory: bool} what the last run in the lines looked like, for the sentence about the server */
    public array $run = ['ready' => false, 'errors' => 0, 'exit' => null, 'crashed' => false, 'memory' => false];

    private float $left;

    /** @param list<array<string, mixed>> $own */
    public function __construct(array $own = [], float $seconds = self::SECONDS)
    {
        $this->left = $seconds;
        $this->own = array_fill_keys(array_column($own, 'id'), true);
        $data = json_decode((string) file_get_contents(__DIR__.'/../data/rules.json'), true, flags: JSON_THROW_ON_ERROR);
        $this->rules = [...$own, ...$data['rules']];
        $this->starts = self::anyOf($data['starts']);
        $this->ready = '~'.implode('|', $data['ready']).'~';
        // Most lines hold none of these words, and only rules without words have to look at them.
        $this->words = self::anyOf(array_merge(...array_column($this->rules, 'has')));
        $this->always = array_values(array_filter($this->rules, fn (array $rule): bool => $rule['has'] === []));
    }

    /**
     * @param  list<Part>  $parts  of one file, in their order
     * @return list<array{id: string, level: string, title: string, do: string, path: string, at: int, line: string, cause: string|null, times: int, values: array<string, string>}>
     */
    public function find(array $parts): array
    {
        $start = microtime(true);
        $steps = (string) ini_get('pcre.backtrack_limit');
        ini_set('pcre.backtrack_limit', self::STEPS);
        try {
            return $this->look($parts, $start + $this->left);
        } finally {
            ini_set('pcre.backtrack_limit', $steps);
            $this->left -= microtime(true) - $start;
        }
    }

    /**
     * @param  list<Part>  $parts
     * @return list<array<string, mixed>>
     */
    private function look(array $parts, float $until): array
    {
        /** @var list<array{0: Part, 1: int}> $all */
        $lines = [];
        $begin = 0;
        $ready = -1;
        foreach ($parts as $part) {
            foreach ($part->lines as $n => $line) {
                if ($line !== '' && preg_match($this->starts, $line, $word, PREG_OFFSET_CAPTURE) && self::isOurs($line, $word[0][1])) {
                    $begin = count($lines);   // an older run is over, what was wrong then may be solved
                } elseif ((str_contains($line, '!') || str_contains($line, 'complete')) && preg_match($this->ready, $line, $word, PREG_OFFSET_CAPTURE) && self::isOurs($line, $word[0][1])) {
                    $ready = count($lines);
                }
                $lines[] = [$part, $n];
            }
        }
        $this->run = ['ready' => $ready >= $begin, 'errors' => 0, 'exit' => null, 'crashed' => false, 'memory' => false];
        $found = [];
        $where = [];
        for ($index = $begin, $count = count($lines); $index < $count; $index++) {
            [$part, $n] = $lines[$index];
            $line = $part->lines[$n];
            if ($index % 64 === 0 && microtime(true) > $until) {
                $this->early = true;
                break;
            }
            $this->run['errors'] += $part->marks[$n] === 'e' ? 1 : 0;
            if (str_contains($line, ' Daemon]:') && preg_match(self::DAEMON, $line) === 1) {
                $this->end($line);
            }
            $rules = $line === '' ? [] : (preg_match($this->words, $line) ? $this->rules : $this->always);
            foreach ($rules as $rule) {
                $values = isset($this->own[$rule['id']]) ? $this->try($rule, $line) : self::fits($rule, $line);
                if ($values === null || ! (isset($this->own[$rule['id']]) ? ! Lines::said($line) : self::isOurs($line, self::place($rule, $line)))) {
                    continue;
                }
                $where[$rule['id']][] = $index;
                $key = $rule['id'].json_encode($values);
                // The last time counts: its line is the proof.
                $found[$key] = ['rule' => $rule, 'values' => $values, 'index' => $index, 'times' => ($found[$key]['times'] ?? 0) + 1];
            }
        }
        $answers = [];
        foreach ($found as $one) {
            ['rule' => $rule, 'index' => $index] = $one;
            $better = array_merge(...array_map(fn (string $id): array => $where[$id] ?? [], $rule['covered'] ?? []), ...[[]]);
            if ($one['times'] < ($rule['times'] ?? 1) && count($where[$rule['id']]) < ($rule['times'] ?? 1) || array_any($better, fn (int $other): bool => $other > $index && $other <= $index + 6)) {
                continue;
            }
            [$part, $n] = $lines[$index];
            $answers[] = [
                'id' => $rule['id'],
                // It got through its start after that, so it was not what keeps it from running.
                'level' => $rule['level'] === 'stop' && $index < $ready ? 'problem' : $rule['level'],
                ...self::words($rule, $one['values']),
                'path' => $part->path,
                'at' => $part->place($n),
                'line' => $part->lines[$n],
                'cause' => ($rule['cause'] ?? false) ? $this->cause($part, $n) : null,
                'times' => $one['times'],
                'values' => $one['values'] + (isset($rule['above']) ? $this->above($rule['above'], $lines, $index) : []),
                'index' => $index,
            ];
        }
        $answers = self::once($answers);
        usort($answers, fn (array $a, array $b): int => [array_search($a['level'], self::LEVELS, true), $b['index']] <=> [array_search($b['level'], self::LEVELS, true), $a['index']]);

        return array_map(function (array $one): array {
            unset($one['index']);

            return $one;
        }, array_slice($answers, 0, self::MOST));
    }

    /** Whether the server wrote this, and not a player who wants us to believe so. `$at` is where the words stand that count. */
    private static function isOurs(string $line, int $at): bool
    {
        if (Lines::said($line)) {
            return false;
        }
        $begins = Lines::begins($line);

        return $begins === null || $at <= $begins;
    }

    /** @param array<string, mixed> $rule one that fits the line */
    private static function place(array $rule, string $line): int
    {
        return preg_match(self::pattern($rule['match']), $line, $found, PREG_OFFSET_CAPTURE) === 1 ? $found[0][1] : 0;
    }

    /** What Wings writes into the console when a server ends by itself. */
    private function end(string $line): void
    {
        if (preg_match('~Detected server process in a crashed state!~', $line) === 1) {
            $this->run['crashed'] = true;
        } elseif (preg_match('~Exit code: (-?\d+)~', $line, $code) === 1) {
            $this->run['exit'] = (int) $code[1];
        } elseif (preg_match('~Out of memory: true~', $line) === 1) {
            $this->run['memory'] = true;
        }
    }

    /**
     * Some programs name the file in one line and the fault in the next.
     *
     * @param  list<array{0: Part, 1: int}>  $lines
     * @return array<string, string>
     */
    private function above(string $match, array $lines, int $index): array
    {
        for ($n = $index; $n >= max(0, $index - 2); $n--) {
            [$part, $at] = $lines[$n];
            if (@preg_match(self::pattern($match), $part->lines[$at], $found) === 1 && self::isOurs($part->lines[$at], 0)) {
                return array_filter($found, fn (int|string $name): bool => is_string($name), ARRAY_FILTER_USE_KEY);
            }
        }

        return [];
    }

    /**
     * A rule of the owner. One that takes too long is left out from then on, and the page says which one it was.
     *
     * @param  array<string, mixed>  $rule
     * @return array<string, string>|null
     */
    private function try(array $rule, string $line): ?array
    {
        $id = $rule['id'];
        if (isset($this->slow[$id])) {
            return null;
        }
        $start = hrtime(true);
        $values = self::fits($rule, $line);
        $gaveUp = $values === null && preg_last_error() !== PREG_NO_ERROR && preg_last_error() !== PREG_BAD_UTF8_ERROR;
        $this->took[$id] = ($this->took[$id] ?? 0) + (hrtime(true) - $start) / 1e9;
        if ($gaveUp || $this->took[$id] > self::ONE) {
            $this->slow[$id] = true;
        } elseif (array_sum($this->took) > self::OWN) {
            $this->slow[(string) array_search(max($left = array_diff_key($this->took, $this->slow)), $left, true)] = true;
            $this->took = array_diff_key($this->took, $this->slow);
        }

        return $values;
    }

    /**
     * Rules without a value to tell them apart, such as "the server is too slow", are said once.
     *
     * @param  list<array<string, mixed>>  $answers
     * @return list<array<string, mixed>>
     */
    private static function once(array $answers): array
    {
        $said = [];
        foreach ($answers as $one) {
            $key = $one['id'].$one['title'];
            if (isset($said[$key])) {
                $one['times'] += $said[$key]['times'];
            }
            $said[$key] = $one;
        }

        return array_values($said);
    }

    /** @return array<string, string>|null the values in the line, or null when the rule does not fit */
    public static function fits(array $rule, string $line): ?array
    {
        if ($rule['has'] !== [] && ! array_any($rule['has'], fn (string $word): bool => str_contains($line, $word))) {
            preg_match('~~', '');   // no error of an older line stays

            return null;
        }
        if (@preg_match(self::pattern($rule['match']), $line, $found) !== 1) {
            return null;
        }
        $values = [];
        foreach ($found as $name => $value) {
            // Two groups for the same thing are called file and file2.
            if (is_string($name) && $value !== '') {
                $name = rtrim($name, '0123456789');
                $values[$name] = mb_substr(trim($value), 0, 200);
            }
        }
        foreach ($rule['minus'] ?? [] as $name => $less) {
            $values[$name] = (string) ((int) ($values[$name] ?? 0) - $less);
        }

        return $values;
    }

    private static function pattern(string $match): string
    {
        return '~'.str_replace('~', '\~', $match).'~';
    }

    /** The line that names the reason: the last "Caused by" below, or the exception right under it. */
    private function cause(Part $part, int $n): ?string
    {
        $cause = null;
        for ($i = $n + 1, $end = min(count($part->lines), $n + 300); $i < $end; $i++) {
            $line = $part->lines[$i];
            $mark = $part->marks[$i];
            if ($mark === 'c') {
                $cause = trim($line);
            } elseif ($i === $n + 1 && $mark === 'e' && ! str_starts_with($line, '[')) {
                $cause = $line;
            } elseif ($mark !== 's') {
                break;
            }
        }

        return $cause;
    }

    /** @return array{title: string, do: string} */
    private static function words(array $rule, array $values): array
    {
        // Names from the log keep their own direction inside a text from right to left.
        $values = array_map(fn (string $value): string => "\u{2068}$value\u{2069}", $values);
        $words = [];
        foreach (['title', 'do'] as $which) {
            $text = $rule[$which] ?? null;
            if (is_array($text)) {
                $language = app()->getLocale();
                $text = $text[$language] ?? $text[substr($language, 0, 2)] ?? $text['en'] ?? reset($text);
            }
            $words[$which] = $text === null ? (string) trans("ext-logs::problems.{$rule['id']}.$which", $values) : strtr($text, array_combine(array_map(fn (string $name): string => ":$name", array_keys($values)), $values));
        }

        return $words;
    }

    /**
     * Lines on which patterns such as (a+)+$ never come to an end: a piece of a test line again and again, and then a sign that does not fit.
     *
     * @param  list<string>  $tests
     */
    private static function isSlow(string $match, array $tests, float $until): bool
    {
        $pattern = self::pattern($match);
        $steps = (string) ini_get('pcre.backtrack_limit');
        ini_set('pcre.backtrack_limit', '1000000');
        try {
            foreach (array_slice($tests, 0, 5) as $test) {
                $signs = mb_str_split(mb_substr($test, 0, 150));
                foreach ($signs as $n => $sign) {
                    foreach ([1, 2, 4] as $size) {
                        $line = implode('', array_slice($signs, 0, $n)).str_repeat(implode('', array_slice($signs, $n, $size)), intdiv(120, $size));
                        foreach (["\x01", " \x01", "\x01$test"] as $end) {
                            $start = hrtime(true);
                            if (@preg_match($pattern, $line.$end) === false && in_array(preg_last_error(), [PREG_BACKTRACK_LIMIT_ERROR, PREG_RECURSION_LIMIT_ERROR, PREG_JIT_STACKLIMIT_ERROR], true)
                                || hrtime(true) - $start > 100_000_000 || microtime(true) > $until) {
                                return true;
                            }
                        }
                    }
                }
            }
        } finally {
            ini_set('pcre.backtrack_limit', $steps);
        }

        return false;
    }

    /** @param list<string> $words */
    private static function anyOf(array $words): string
    {
        return '~'.implode('|', array_map(fn (string $word): string => preg_quote($word, '~'), array_unique($words))).'~';
    }

    /**
     * Rules an owner wrote. Each one has to prove itself with a line it fits, and that it is quick with lines made to be slow.
     *
     * @param  bool  $prove  not needed again for rules that were saved
     * @return list<array<string, mixed>>
     *
     * @throws Unfit
     */
    public static function read(string $json, bool $prove = true): array
    {
        if (trim($json) === '') {
            return [];
        }
        try {
            $rules = json_decode($json, true, 12, JSON_THROW_ON_ERROR);
        } catch (JsonException $problem) {
            throw new Unfit('rules_json', ['why' => $problem->getMessage()]);
        }
        $rules = is_array($rules) && isset($rules['rules']) ? $rules['rules'] : $rules;
        if (! is_array($rules) || ! array_is_list($rules) || count($rules) > 100) {
            throw new Unfit('rules_list');
        }
        $clean = [];
        $until = microtime(true) + 15;
        foreach ($rules as $n => $rule) {
            $name = is_array($rule) && is_string($rule['id'] ?? null) ? $rule['id'] : '#'.($n + 1);
            $has = array_values((array) ($rule['has'] ?? []));
            $tests = array_values((array) ($rule['test'] ?? []));
            $text = fn (mixed $text): bool => is_string($text) && trim($text) !== '' && mb_strlen($text) <= 1000;
            $texts = fn (mixed $given): bool => $text($given) || (is_array($given) && $given !== [] && array_all($given, fn (mixed $one, int|string $language): bool => is_string($language) && $text($one)));
            if (! is_array($rule) || ! preg_match('~^[a-z][a-z0-9-]{0,47}$~D', $name) || ! in_array($rule['level'] ?? null, self::LEVELS, true) || ! $text($rule['match'] ?? null)
                || ! $texts($rule['title'] ?? null) || ! $texts($rule['do'] ?? null) || ! array_all($has, $text) || $tests === [] || ! array_all($tests, $text)) {
                throw new Unfit('rules_shape', ['rule' => $name]);
            }
            if (@preg_match(self::pattern($rule['match']), '') === false) {
                throw new Unfit('rules_pattern', ['rule' => $name]);
            }
            $rule = ['id' => $name, 'level' => $rule['level'], 'has' => $has, 'match' => $rule['match'], 'title' => $rule['title'], 'do' => $rule['do'], 'test' => $tests];
            foreach ($prove ? $tests : [] as $test) {
                if (self::fits($rule, $test) === null) {
                    throw new Unfit('rules_test', ['rule' => $name, 'line' => mb_substr($test, 0, 120)]);
                }
            }
            if ($prove && self::isSlow($rule['match'], $tests, $until)) {
                throw new Unfit('rules_slow', ['rule' => $name]);
            }
            $clean[] = $rule;
        }

        return $clean;
    }
}
