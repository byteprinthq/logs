<?php

declare(strict_types=1);

namespace Logs;

use InflateContext;

/** Opens a .gz file while it arrives and hands on what is in it, up to a limit. */
final class Unpack implements Taker
{
    /** Small bites: a thousandfold packed one still fits into memory. */
    private const int BITE = 4096;

    /** The limit was reached, there is more in the file. */
    public bool $cut = false;

    /** Not a whole .gz file. What came before that place is used. */
    public bool $broken = false;

    private ?InflateContext $zip;

    private int $given = 0;

    private int $bytes = 0;

    private bool $enough = false;

    public function __construct(private readonly Taker $next, private readonly int $most)
    {
        $this->zip = inflate_init(ZLIB_ENCODING_GZIP) ?: null;
    }

    public function take(string $bytes): bool
    {
        foreach (str_split($bytes, self::BITE) as $bite) {
            while ($bite !== '') {
                $rest = '';
                $out = $this->zip === null ? false : @inflate_add($this->zip, $bite);
                if ($this->zip === null || $out === false) {
                    $this->broken = true;
                    $this->zip = null;

                    return false;
                }
                $this->given += strlen($bite);
                if (inflate_get_status($this->zip) === ZLIB_STREAM_END) {
                    // Some programs put several packed pieces one after the other into one file.
                    $left = $this->given - inflate_get_read_len($this->zip);
                    $rest = $left > 0 ? substr($bite, -$left) : '';
                    $this->zip = inflate_init(ZLIB_ENCODING_GZIP) ?: null;
                    $this->given = 0;
                }
                $room = $this->most - $this->bytes;
                $this->cut = strlen($out) > $room;
                $out = $this->cut ? substr($out, 0, $room) : $out;
                $this->bytes += strlen($out);
                if (($out !== '' && ! $this->next->take($out)) || $this->cut) {
                    $this->enough = true;

                    return false;
                }
                $bite = $rest;
            }
        }

        return true;
    }

    public function end(): void
    {
        // Nobody stopped it, and the last piece has no end: the file was cut off.
        $this->broken = $this->broken || (! $this->enough && $this->given > 0);
        $this->next->end();
    }
}
