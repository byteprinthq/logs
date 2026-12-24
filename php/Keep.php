<?php

declare(strict_types=1);

namespace Logs;

/** Keeps one stretch of a file, or its end when nobody knows how long it is. Everything else goes by without being stored. */
final class Keep implements Taker
{
    public string $head = '';

    public string $body = '';

    /** The line that runs into the kept part: where it begins, and its first bytes. */
    public int $lineAt = 0;

    public string $line = '';

    /** How far the file was read. */
    public int $at = 0;

    /**
     * @param  int|null  $from  null: the end of the file, `$last` bytes of it
     * @param  int  $first  so much of the start is kept as well
     */
    public function __construct(public ?int $from, private readonly ?int $to, private readonly int $last = 0, private readonly int $first = 0) {}

    public function take(string $bytes): bool
    {
        $start = $this->at;
        $length = strlen($bytes);
        $this->at += $length;
        if (strlen($this->head) < $this->first) {
            $this->head .= substr($bytes, 0, $this->first - strlen($this->head));
        }
        if ($this->from === null) {
            $this->body .= $bytes;
            if (strlen($this->body) > 2 * $this->last) {
                $this->pass(substr($this->body, 0, -$this->last), $this->at - strlen($this->body));
                $this->body = substr($this->body, -$this->last);
            }

            return true;
        }
        $begin = max(0, $this->from - $start);
        if ($begin > 0) {
            $this->pass($begin < $length ? substr($bytes, 0, $begin) : $bytes, $start);
        }
        $end = $this->to === null ? $length : min($length, $this->to - $start);
        if ($end > $begin) {
            $this->body .= substr($bytes, $begin, $end - $begin);
        }

        return $this->to === null || $this->at < $this->to;
    }

    public function end(): void
    {
        if ($this->from === null) {
            if (strlen($this->body) > $this->last) {
                $this->pass(substr($this->body, 0, -$this->last), $this->at - strlen($this->body));
                $this->body = substr($this->body, -$this->last);
            }
            $this->from = $this->at - strlen($this->body);
        }
        // The start and the end touch: then it is one piece.
        if ($this->head !== '' && $this->from <= strlen($this->head)) {
            $this->body = substr($this->head, 0, $this->from).$this->body;
            $this->head = '';
            $this->from = 0;
        }
    }

    /** The same place with another text. */
    public function with(string $body): self
    {
        $this->body = $body;

        return $this;
    }

    /** Bytes that are not kept: only the beginning of the last line in them matters. */
    private function pass(string $bytes, int $at): void
    {
        $end = strrpos($bytes, "\n");
        if ($end !== false) {
            $this->lineAt = $at + $end + 1;
            $this->line = substr($bytes, $end + 1, Lines::LONGEST);
        } elseif (strlen($this->line) < Lines::LONGEST) {
            $this->line .= substr($bytes, 0, Lines::LONGEST - strlen($this->line));
        }
    }
}
