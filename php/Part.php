<?php

declare(strict_types=1);

namespace Logs;

use JsonSerializable;

/** Some lines of a file and where they stand in it. */
final class Part implements JsonSerializable
{
    private bool $afresh = false;

    /**
     * @param  list<string>  $lines
     * @param  list<int>  $sizes
     */
    public function __construct(
        public readonly string $path,
        public readonly int $from,
        public readonly int $to,
        public readonly ?int $size,
        public readonly array $lines,
        public readonly array $sizes,
        public readonly string $marks,
        private readonly bool $open = false,
        private readonly bool $limit = false,
        private readonly bool $broken = false,
    ) {}

    public static function of(string $path, int $from, string $body, ?int $size, bool $limit = false, bool $broken = false, bool $carets = false): self
    {
        $split = Lines::split($body, $carets);

        return new self($path, $from, $from + strlen($body), $size, $split['lines'], $split['sizes'], $split['marks'], $split['open'], $limit, $broken);
    }

    /** One line that is longer than what is read at once: its beginning, and how much is left out. */
    public static function giant(string $path, int $from, int $to, string $begin, int $length, bool $open, ?int $size, bool $carets = false): self
    {
        // Two bytes less than what a line may have, so that the end is cut here and nowhere else.
        $begin = rtrim(Lines::tidy(mb_strcut($begin, 0, Lines::LONGEST - 2, 'UTF-8'), $carets));
        $line = $begin.' … +'.max(1, $length - Lines::LONGEST + 2);

        return new self($path, $from, $to, $size, [$line], [$to - $from], Lines::mark($begin), $open);
    }

    /** The file was begun anew since the browser last asked. */
    public function afresh(): self
    {
        $this->afresh = true;

        return $this;
    }

    /** Where a line begins in the file. */
    public function place(int $line): int
    {
        return $this->from + array_sum(array_slice($this->sizes, 0, $line));
    }

    public function jsonSerialize(): array
    {
        return ['from' => $this->from, 'to' => $this->to, 'size' => $this->size, 'lines' => $this->lines, 'sizes' => $this->sizes, 'marks' => $this->marks,
            'open' => $this->open, 'afresh' => $this->afresh, 'limit' => $this->limit, 'broken' => $this->broken];
    }
}
