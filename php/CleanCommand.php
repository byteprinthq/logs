<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Throwable;

final class CleanCommand extends Command
{
    protected $signature = 'logs:clean';

    protected $description = 'Removes shared logs whose time is up, and previews nobody used';

    /** So many are asked to be deleted at mclo.gs in one run. The rest waits for the next one. */
    private const int OUTSIDE = 10;

    /** Asked by the scheduler before it starts anything: without shared logs there is nothing to clean. */
    public static function waits(): bool
    {
        try {
            return Share::query()->exists();
        } catch (Throwable) {
            // The tables are not there yet, or not any more.
            return false;
        }
    }

    public function handle(McLogs $outside): int
    {
        // Links of people who lost the right end for good, also when they get it back later.
        foreach (Share::query()->select(['id', 'server_id', 'user_id', 'address', 'ends_at'])->with(['user', 'server.subusers'])->where('ends_at', '>', now())->lazyById(200) as $share) {
            if (! $share->allowed()) {
                $share->finish();
            }
        }
        $gone = Share::query()->whereNull('ends_at')->where('created_at', '<=', now()->subHour())->delete();
        $asked = $waiting = 0;
        foreach (Share::query()->select(['id', 'address', 'ends_at'])->where('ends_at', '<=', now())->lazyById(200) as $share) {
            if (isset($share->address['id']) && ($share->address['token'] ?? '') !== '') {
                // Whoever does not answer is asked again after an hour, for a month.
                if ($share->ends_at->isAfter(now()->subDays(30)) && ($asked >= self::OUTSIDE || ! Cache::add("logs:outside:$share->id", true, 3600))) {
                    $waiting++;

                    continue;
                }
                $asked++;
                $lock = Cache::lock("logs:share:$share->id", 60);
                if (! $lock->get()) {
                    $waiting++;

                    continue;
                }
                try {
                    $done = $outside->forget($share);
                } finally {
                    $lock->release();
                }
                if (! $done && $share->ends_at->isAfter(now()->subDays(30))) {
                    $waiting++;

                    continue;
                }
            }
            $gone += $share->delete() ? 1 : 0;
        }
        $this->info("$gone removed".($waiting ? ", $waiting still to be deleted at mclo.gs" : ''));

        return self::SUCCESS;
    }
}
