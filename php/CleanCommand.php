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

    /** Asked by the scheduler before it starts anything: without shared logs there is nothing to clean. */
    public static function waits(): bool
    {
        try {
            return Share::query()->exists() || Sent::query()->whereNull('given_up_at')->exists();
        } catch (Throwable) {
            // The tables are not there yet, or not any more.
            return false;
        }
    }

    public function handle(McLogs $outside): int
    {
        // Links of people who lost the right end for good, also when they get it back later.
        foreach (Share::query()->select(['id', 'server_id', 'user_id', 'path', 'address', 'ends_at', 'created_at'])->with(['user', 'server.subusers'])->whereNotNull('ends_at')->lazyById(200) as $share) {
            if ($share->ends_at->isPast()) {
                $share->finish('time');
            } elseif (! $share->allowed()) {
                $share->finish($share->user === null ? 'person' : 'right');
            } elseif (isset($share->address['id'])) {
                Sent::of($share);   // sent while an older version of this extension was in use
            }
        }
        Share::query()->whereNull('ends_at')->where('created_at', '<=', now()->subHour())->delete();
        Sent::orphans();
        Sent::ask($outside);
        $open = Sent::open()->count();
        $this->info($open ? "$open still to be deleted at mclo.gs" : 'Nothing is waiting');

        return self::SUCCESS;
    }
}
