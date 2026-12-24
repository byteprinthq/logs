<?php

declare(strict_types=1);

namespace Logs;

/** Gets a file piece by piece while it arrives. */
interface Taker
{
    /** @return bool false when it has enough: the transfer ends then */
    public function take(string $bytes): bool;

    public function end(): void;
}
