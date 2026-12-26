<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

/** Deletes ended logs at mclo.gs. In the queue, because an address outside may not answer, and the panel's planner must not wait for it. */
final class Withdraw implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $timeout = 40;

    public int $tries = 1;

    public int $uniqueFor = 300;

    /** A short piece, the rest the next time: Sent::ask() counts, looks at the clock before every question, and stops when nobody answers. */
    public function handle(McLogs $outside): void
    {
        Sent::ask($outside);
    }
}
