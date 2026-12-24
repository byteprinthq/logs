<?php

declare(strict_types=1);

namespace Logs;

use RuntimeException;

/** A rule of the owner that cannot be used. The message names it. */
final class Unfit extends RuntimeException
{
    /** @param array<string, string> $values */
    public function __construct(public readonly string $word, array $values = [])
    {
        parent::__construct(Owner::say($word, $values));
    }
}
