<?php

declare(strict_types=1);

namespace Logs;

use Symfony\Component\Yaml\Yaml;
use Throwable;

/**
 * Corrections of a text file that are certain: each one either gives exactly one result that can be checked, or null.
 * Nothing in here asks the node or the database.
 */
final class Mend
{
    /** Larger files are not settings somebody has to be helped with. */
    public const int LARGEST = 512 * 1024;

    private const int LINES = 40;

    public static function text(string $what, string $bytes, string $flag = ''): ?string
    {
        if (strlen($bytes) > self::LARGEST || str_contains($bytes, "\0") || ! mb_check_encoding($bytes, 'UTF-8')) {
            return null;
        }
        $new = match ($what) {
            'ip' => self::ip($bytes),
            'tabs' => self::tabs($bytes),
            'flag' => self::flag($bytes, $flag),
            'ends' => self::ends($bytes),
            'comma' => self::comma($bytes),
            default => null,
        };

        return $new === $bytes ? null : $new;
    }

    /** server.properties: an address this machine does not have. Empty means every address, which is what the panel needs. */
    private static function ip(string $bytes): ?string
    {
        $new = preg_replace('~^(server-ip[ \t]*=)(?![ \t]*0\.0\.0\.0[ \t]*\r?$)[ \t]*[^\s]+[ \t]*(?=\r?$)~m', '$1', $bytes, -1, $count);

        return $count === 1 ? $new : null;
    }

    /** YAML does not take tabs at the beginning of a line. Only when the file can be read afterwards, and reads the same however wide a tab is taken. */
    private static function tabs(string $bytes): ?string
    {
        // References could make a small file huge.
        if (strlen($bytes) > 200 * 1024 || preg_match('~(?:^|[\s\[{,])[&*]\w~', $bytes) === 1 || preg_match('~^[ ]*\t~m', $bytes) !== 1 || self::yaml($bytes) !== null) {
            return null;
        }
        $first = $means = null;
        foreach ([2, 4, 8] as $wide) {
            $new = (string) preg_replace_callback('~^[ \t]*\t[ \t]*~m', fn (array $found): string => str_replace("\t", str_repeat(' ', $wide), $found[0]), $bytes);
            $read = self::yaml($new);
            if ($read === null) {
                continue;
            }
            if ($first !== null && $read[0] !== $means) {
                return null;
            }
            $first ??= $new;
            $means = $read[0];
        }

        return $first;
    }

    /** @return array{mixed}|null */
    private static function yaml(string $bytes): ?array
    {
        try {
            return [Yaml::parse($bytes, Yaml::PARSE_CUSTOM_TAGS | Yaml::PARSE_DATETIME)];
        } catch (Throwable) {
            return null;
        }
    }

    /** user_jvm_args.txt: a word Java does not know. A line that begins with # is a remark there. */
    private static function flag(string $bytes, string $flag): ?string
    {
        if (preg_match('~^[A-Za-z][A-Za-z0-9]*(?:=[^\s]*)?$~D', $flag) !== 1) {
            return null;
        }
        $name = preg_quote(explode('=', $flag)[0], '~');
        $new = preg_replace("~^([ \\t]*)(-XX:[+-]?$name(?:=\\S*)?[ \\t]*)(?=\\r?$)~m", '$1# $2', $bytes, -1, $alone);

        return $alone === 1 && preg_match_all("~^[^#\\n]*-XX:[+-]?$name(?![A-Za-z0-9])~m", $bytes) === 1 ? $new : null;
    }

    /** A script that was saved on Windows: the program in its first line is looked for with the invisible sign at the end. */
    private static function ends(string $bytes): ?string
    {
        return preg_match('~^#![^\r\n]*\r\n~', $bytes) === 1 ? str_replace("\r\n", "\n", $bytes) : null;
    }

    /** JSON with a comma after the last entry, and nothing else wrong. */
    private static function comma(string $bytes): ?string
    {
        if (json_validate($bytes)) {
            return null;
        }
        $new = preg_replace('~"(?:[^"\\\\]|\\\\.)*+(?:"|\z)(*SKIP)(*FAIL)|,(?=\s*+[}\]])~s', '', $bytes);

        return is_string($new) && json_validate($new) ? $new : null;
    }

    /**
     * The lines that change, for the person to see before the press. Every mend keeps the number of lines.
     *
     * @return array{lines: list<array{line: int, before: string, after: string}>, more: int}
     */
    public static function difference(string $was, string $will): array
    {
        [$old, $new] = [explode("\n", $was), explode("\n", $will)];
        $lines = [];
        $all = 0;
        foreach ($old as $n => $line) {
            if ($line === ($new[$n] ?? null)) {
                continue;
            }
            if (++$all <= self::LINES) {
                $lines[] = ['line' => $n + 1, 'before' => self::drawn($line), 'after' => self::drawn($new[$n] ?? '')];
            }
        }

        return ['lines' => $lines, 'more' => max(0, $all - self::LINES)];
    }

    /** Signs nobody sees are what these mends are about, so they are drawn. */
    private static function drawn(string $line): string
    {
        $line = (string) preg_replace_callback('~^[ \t]*\t[ \t]*~', fn (array $found): string => str_replace("\t", '[TAB]', $found[0]), mb_substr($line, 0, 500));
        $line = str_ends_with($line, "\r") ? substr($line, 0, -1).'[CR]' : $line;

        return Lines::tidy($line);
    }
}
