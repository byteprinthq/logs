<?php

declare(strict_types=1);

namespace Logs;

/** Looks through a file of any size and keeps the last hits, one per line. */
final class Scan implements Taker
{
    private const int PIECE = 256 * 1024;

    /** @var list<array{at: int, line: int, text: string, mark: string}> */
    public array $hits = [];

    public int $found = 0;

    public int $at = 0;

    public bool $early = false;

    private string $rest = '';

    private int $restAt = 0;

    private int $line = 1;

    private readonly float $until;

    /** @param string $pattern a regular expression that never goes over the end of a line */
    public function __construct(private readonly string $pattern, private readonly int $most, int $seconds, private readonly bool $onlyProblems = false, private readonly bool $carets = false)
    {
        $this->until = microtime(true) + $seconds;
    }

    public static function text(string $text, int $most, int $seconds, bool $carets = false): self
    {
        return new self('~'.preg_quote($text, '~').'~'.(mb_check_encoding($text, 'ASCII') ? 'i' : 'iu'), $most, $seconds, carets: $carets);
    }

    public function take(string $bytes): bool
    {
        $this->rest .= $bytes;
        $this->at += strlen($bytes);
        if (strlen($this->rest) < self::PIECE) {
            return true;
        }
        $cut = strrpos($this->rest, "\n");
        if ($cut === false && strlen($this->rest) < 4 * self::PIECE) {
            return true;
        }
        $this->look($cut === false ? strlen($this->rest) : $cut + 1);

        return ! ($this->early = microtime(true) > $this->until);
    }

    public function end(): void
    {
        $this->look(strlen($this->rest));
    }

    private function look(int $length): void
    {
        $text = substr($this->rest, 0, $length);
        $this->rest = substr($this->rest, $length);
        if (str_ends_with($this->pattern, 'u') && ! mb_check_encoding($text, 'UTF-8')) {
            $text = $this->sameLength($text);
        }
        $from = $counted = 0;
        while ($from < $length && preg_match($this->pattern, $text, $found, PREG_OFFSET_CAPTURE, $from) === 1) {
            $hit = $found[0][1];
            $start = $hit === 0 ? 0 : (($before = strrpos($text, "\n", $hit - $length - 1)) === false ? 0 : $before + 1);
            $end = strpos($text, "\n", $hit);
            $end = $end === false ? $length : $end;
            $this->line += substr_count($text, "\n", $counted, $start - $counted);
            $counted = $start;
            $line = Lines::tidy(substr($text, $start, $end - $start), $this->carets);
            $mark = Lines::mark($line);
            if (! $this->onlyProblems || in_array($mark, ['e', 'w', 'c'], true)) {
                $this->found++;
                $this->hits[] = ['at' => $this->restAt + $start, 'line' => $this->line, 'text' => mb_substr($line, 0, 400), 'mark' => $mark];
                if (count($this->hits) >= 2 * $this->most) {
                    $this->hits = array_slice($this->hits, -$this->most);
                }
            }
            $from = $end + 1;
        }
        $this->line += substr_count($text, "\n", $counted);
        $this->restAt += $length;
    }

    /** Bytes that are no letters become question marks, so that every place in the file keeps its number. */
    private function sameLength(string $text): string
    {
        return (string) preg_replace_callback('~(?:[\x00-\x7f]|[\xc2-\xdf][\x80-\xbf]|\xe0[\xa0-\xbf][\x80-\xbf]|[\xe1-\xec\xee\xef][\x80-\xbf]{2}|\xed[\x80-\x9f][\x80-\xbf]|\xf0[\x90-\xbf][\x80-\xbf]{2}|[\xf1-\xf3][\x80-\xbf]{3}|\xf4[\x80-\x8f][\x80-\xbf]{2})++(*SKIP)(*FAIL)|.~s', fn (): string => '?', $text);
    }
}
