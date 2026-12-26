<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Throwable;

final class CleanCommand extends Command
{
    protected $signature = 'logs:clean';

    protected $description = 'Removes shared logs whose time is up, previews nobody used, and copies of repairs that are too old to be taken back';

    /** It runs inside the panel's planner and holds up the work of others, so it does a piece and goes on the next time. */
    private const int ROWS = 300;

    private const float SECONDS = 3;

    /** Asked by the scheduler before it starts anything: without shared logs there is nothing to clean. */
    public static function waits(): bool
    {
        try {
            return Share::query()->exists() || Sent::query()->whereNull('given_up_at')->exists() || self::repairs()->exists();
        } catch (Throwable) {
            // The tables are not there yet, or not any more.
            return false;
        }
    }

    /** @return \Illuminate\Database\Eloquent\Builder<Repair> */
    private static function repairs(): \Illuminate\Database\Eloquent\Builder
    {
        return Repair::query()->where('created_at', '<', now()->subDays(Repair::DAYS));
    }

    /** What the planner does: a piece here, and one job for the queue when something lies outside. */
    public static function plan(): void
    {
        [, $due] = self::tidy();
        if ($due && ! Sent::rests()) {
            Withdraw::dispatch();
        }
    }

    /** By hand: all of it at once. */
    public function handle(McLogs $outside): int
    {
        [$gone, $due] = self::tidy();
        $due && Sent::ask($outside);
        $this->info("$gone removed here");

        return self::SUCCESS;
    }

    /**
     * The next rows of a kind. After the last one it begins again.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Share>  $all
     * @return iterable<Share>
     */
    private static function piece(string $name, \Illuminate\Database\Eloquent\Builder $all, float $until): iterable
    {
        $key = "logs:clean:$name";
        $after = (int) Cache::get($key, 0);
        $rows = $all->where('id', '>', $after)->orderBy('id')->limit(self::ROWS)->get();
        foreach ($rows as $n => $row) {
            if (microtime(true) > $until) {
                Cache::put($key, $rows[$n - 1]->id ?? $after, now()->addDay());

                return;
            }
            yield $row;
        }
        $rows->count() < self::ROWS ? Cache::forget($key) : Cache::put($key, $rows->last()->id, now()->addDay());
    }

    /** Only our own tables. @return array{int, bool} how many are gone, whether something is to be deleted at mclo.gs */
    public static function tidy(): array
    {
        $until = microtime(true) + self::SECONDS;
        // Links of people who lost the right end for good, also when they get it back later.
        $gone = 0;
        foreach (self::piece('open', Share::query()->select(['id', 'server_id', 'user_id', 'path', 'address', 'ends_at', 'created_at'])->with(['user', 'server.subusers'])->where('ends_at', '>', now()), $until) as $share) {
            if (! $share->allowed()) {
                $share->finish($share->user === null ? 'person' : 'right');
                $gone++;
            } elseif (isset($share->address['id'])) {
                Sent::of($share);   // sent while an older version of this extension was in use
            }
        }
        // Every one of these goes, so the next run begins with the next ones by itself.
        foreach (Share::query()->select(['id', 'server_id', 'user_id', 'path', 'address', 'ends_at', 'created_at'])->with(['user', 'server'])->where('ends_at', '<=', now())->orderBy('id')->limit(self::ROWS)->get() as $share) {
            if (microtime(true) > $until + self::SECONDS) {
                break;
            }
            $share->finish('time');
            $gone++;
        }
        $gone += Share::query()->whereNull('ends_at')->where('created_at', '<=', now()->subHour())->limit(self::ROWS)->delete();
        Sent::orphans();
        self::repairs()->limit(self::ROWS)->delete();

        return [$gone, Sent::due()->exists()];
    }
}
