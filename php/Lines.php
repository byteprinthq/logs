<?php

declare(strict_types=1);

namespace Logs;

/** Text becomes lines, and each line gets a mark: how bad it is. */
final class Lines
{
    /** One letter per line: e error, w warning, i information, d for developers, s a step of a stack trace, c its cause, n nothing said. */
    private const array LEVELS = [
        'TRACE' => 'd', 'DEBUG' => 'd', 'INFO' => 'i', 'NOTICE' => 'i', 'WARN' => 'w', 'WARNING' => 'w',
        'ERROR' => 'e', 'SEVERE' => 'e', 'FATAL' => 'e', 'CRITICAL' => 'e', 'ERR!' => 'e', 'EXCEPTION' => 'e',
    ];

    /** The first word for a level near the start of the line decides. */
    private const string LEVEL = '~^.{0,120}?(?:'
        .'(?:^|[\[\]/|(\s.:])(TRACE|DEBUG|INFO|NOTICE|WARNING|WARN|ERROR|SEVERE|FATAL|CRITICAL|ERR!)(?=[\]/:|)\s]|$)'
        .'|[\[(]((?i:trace|debug|info|warning|warn|error|fatal|exception))[\])]'
        .'|(?:^|[\s|])((?:Warning|Error|Fatal|warning|warn|error|fatal|info|debug))(?=:)'
        .'|\blevel=(trace|debug|info|warning|warn|error|fatal)\b)~';

    private const string FAILED = '~^(?:Exception in thread |Traceback \(|[\w$]+(?:[./][\w$]+)+(?:Exception|Error|Throwable)\b|\w*(?:Exception|Error)(?: \[\w+\])?:)~';

    private const string CAUSE = '~^\s*Caused by: ~';

    private const string STEP = '~^\s+at\s|^\s*\.{3} \d+ (?:more|common)|^\s+Suppressed: |^\s+File ".+", line \d+|^\s*\[C\]:|^stack traceback:|^\s*--- End of (?:inner exception )?stack trace~';

    /** What a search for problems in a whole file looks for. Made of the words above, one line at a time. */
    public const string PROBLEM = '~^(?=[^\n]{0,130}(?:WARN|ERR|SEVERE|FATAL|CRITICAL|[Ww]arn|[Ee]rror|[Ff]atal|Exception|Traceback|Caused by))~m';

    public const int LONGEST = 4000;

    /** Signs nobody sees. They could hide a password from the cleaning, or show a name the wrong way round. */
    private const array UNSEEN = [
        "\u{00AD}" => '', "\u{061C}" => '', "\u{200B}" => '', "\u{200E}" => '', "\u{200F}" => '', "\u{2060}" => '', "\u{FEFF}" => '', "\u{2028}" => ' ', "\u{2029}" => ' ',
        "\u{202A}" => '[U+202A]', "\u{202B}" => '[U+202B]', "\u{202C}" => '[U+202C]', "\u{202D}" => '[U+202D]', "\u{202E}" => '[U+202E]',
        "\u{2066}" => '[U+2066]', "\u{2067}" => '[U+2067]', "\u{2068}" => '[U+2068]', "\u{2069}" => '[U+2069]',
    ];

    /**
     * @return array{lines: list<string>, sizes: list<int>, marks: string, open: bool} sizes are bytes in the file, `open` means that the last line has no end yet
     */
    public static function split(string $body, bool $carets = false): array
    {
        if ($body === '') {
            return ['lines' => [], 'sizes' => [], 'marks' => '', 'open' => false];
        }
        $lines = explode("\n", $body);
        $open = end($lines) !== '';
        if (! $open) {
            array_pop($lines);
        }
        $last = count($lines) - 1;
        $sizes = [];
        $marks = '';
        $mark = 'n';
        foreach ($lines as $n => $line) {
            $sizes[] = strlen($line) + ($n < $last || ! $open ? 1 : 0);
            $lines[$n] = $line = self::tidy($line, $carets);
            $marks .= $mark = self::mark($line, $mark);
        }

        return ['lines' => $lines, 'sizes' => $sizes, 'marks' => $marks, 'open' => $open];
    }

    /** What turns the direction of a text is shown by its number, other signs nobody sees are left out. */
    public static function seen(string $text): string
    {
        return strpbrk($text, "\xc2\xd8\xe2\xef") === false ? $text : strtr($text, self::UNSEEN);
    }

    /**
     * Without colours for terminals and other signs nobody can read.
     *
     * @param  bool  $carets  the game writes colours as ^1 to ^9
     */
    public static function tidy(string $line, bool $carets = false): string
    {
        $length = strlen($line);
        if ($length > self::LONGEST) {
            $line = mb_strcut($line, 0, self::LONGEST, 'UTF-8').' … +'.($length - self::LONGEST);
        }
        $line = rtrim($line, "\r");
        if (($cut = strrpos($line, "\r")) !== false) {
            $line = substr($line, $cut + 1);   // a line that wrote over itself, such as a progress bar
        }
        if (strpbrk($line, "\x1b\xa7^\x00\x07\x08\x7f") !== false) {
            $line = (string) preg_replace(['~\x1b(?:\[[0-9;?]*[ -/]*[@-\~]|\][^\x07\x1b]*(?:\x07|\x1b\\\\)|[@-Z\\\\-_])~', '~\xc2\xa7(?:x|[0-9a-fk-orA-FK-OR])~'], '', $line);
            if ($carets) {
                // "10^7" is a number, unless a colour began before it that it ends.
                $line = (string) preg_replace(preg_match('~(?:^|[\s\[(<:|])\^\d~', $line) ? '~\^\d~' : '~(?<![\d)])\^\d~', '', $line);
            }
        }
        if (! mb_check_encoding($line, 'UTF-8')) {
            $line = mb_scrub($line, 'UTF-8');
        }

        return self::seen((string) preg_replace('~[\x00-\x08\x0b-\x1f\x7f]~', '', $line));
    }

    /**
     * Whether a player speaks in this line, or it is about one: chat, commands, joining. Nothing in it is ever a fault, whatever it says.
     * The shapes stand in data/rules.json, because the console page needs them, too.
     */
    public static function said(string $line): bool
    {
        static $shapes = null;
        $shapes ??= '~'.implode('|', json_decode((string) file_get_contents(__DIR__.'/../data/rules.json'), true, flags: JSON_THROW_ON_ERROR)['said']).'~';

        return preg_match($shapes, $line) === 1;
    }

    /**
     * Where the message begins in a line of level INFO or below, null in any other line. Chat plugins write in shapes of their own, but there is always
     * a name in front, so a fault that is only information has to stand at the very beginning.
     */
    public static function begins(string $line): ?int
    {
        if (preg_match(self::LEVEL, $line, $found, PREG_OFFSET_CAPTURE) !== 1 || ! in_array(self::LEVELS[strtoupper(end($found)[0])], ['i', 'd'], true)) {
            return null;
        }
        $from = end($found)[1] + strlen(end($found)[0]);
        // "INFO]: ", "INFO] [minecraft/DedicatedServer]: ", "Info] ", and what may stand before the reason itself.
        preg_match('~\G[^\]\s:]*+\]?(?:\s\[[\w$]+[/.][\w$./ -]*\])?[\s:|-]*+(?:Disconnecting .{1,300}?: |[\w.]+(?: \(/[^)]*\))? lost connection: (?=Outdated )|(?:Caused by: )?(?:[\w$]+\.){2,}[\w$]+: )?~', $line, $head, 0, $from);

        return $from + strlen($head[0] ?? '');
    }

    public static function mark(string $line, string $before = 'n'): string
    {
        if ($line === '') {
            return 'n';
        }
        if (preg_match(self::STEP, $line) || ($before === 's' && str_starts_with($line, '    '))) {
            return 's';
        }
        if (preg_match(self::CAUSE, $line)) {
            return 'c';
        }
        if (preg_match(self::LEVEL, $line, $found)) {
            $level = self::LEVELS[strtoupper(end($found))];

            return ($level === 'e' || $level === 'w') && self::said($line) ? 'n' : $level;
        }

        return preg_match(self::FAILED, $line) && ! self::said($line) ? 'e' : 'n';
    }
}
