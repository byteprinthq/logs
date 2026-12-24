<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Contracts\Debug\ShouldntReport;
use Illuminate\Http\JsonResponse;
use RuntimeException;

/** Expected, so not for the log of the panel. The message is a sentence for people. */
final class Refused extends RuntimeException implements ShouldntReport
{
    public function __construct(string $word, private readonly int $status = 422, array $values = [])
    {
        parent::__construct(Owner::say($word, $values));
    }

    public function render(): JsonResponse
    {
        return new JsonResponse(['message' => $this->getMessage()], $this->status);
    }
}
