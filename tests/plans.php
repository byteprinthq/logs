<?php

// With Plans: links open at once, how long they last, mclo.gs.
// docker cp . <panel>:/tmp/wire-logs && docker exec <panel> php /tmp/wire-logs/tests/plans.php
declare(strict_types=1);

use Illuminate\Support\Facades\DB;
use Logs\Owner;
use Logs\Share;
use Logs\SharesController;

require __DIR__.'/stand.php';
$tables();
$days = Owner::number('share_days');

$is('without: 50 links', 50, Owner::links($server));
$is('without: days of the panel', $days, Owner::days($server));
$plans();
$is('defaults change nothing', [50, $days], [Owner::links($server), Owner::days($server)]);
$limit([], false);
$is('closed: no links', 0, Owner::links($server));
$limit(['days' => 1]);
$is('days of the plan', 1, Owner::days($server));
$limit(['outside' => false]);
$is('not to mclo.gs', false, Owner::mclogs($server));

$room = new ReflectionMethod(SharesController::class, 'room');
$counted = new ReflectionMethod(SharesController::class, 'counted');
$share = fn (): Share => Share::query()->create(['server_id' => $server->id, 'user_id' => $owner->id, 'path' => 'plans-test', 'text' => (string) gzencode('x'), 'lines' => 1, 'size' => 1, 'counts' => [], 'ends_at' => now()->addHour()]);
$mine = fn () => Share::query()->where('path', 'plans-test');
$there = Share::query()->where('server_id', $server->id)->where('ends_at', '>', now())->count();
$begin();
$limit(['links' => $there + 2]);
$share();
$is('one more has room', '', $no(fn () => $room->invoke(new SharesController, $server)));
$share();
$is('full, with the number', true, str_contains($no(fn () => $room->invoke(new SharesController, $server)), (string) ($there + 2)));
$limit(['links' => 1]);
$is('lowered: the links stay', 2, $mine()->count());
$is('lowered: no new one', true, $no(fn () => $room->invoke(new SharesController, $server)) !== '');
$limit(['links' => 0]);
$may = new ReflectionMethod(SharesController::class, 'may');
$request = Illuminate\Http\Request::create('/', 'DELETE');
$request->setUserResolver(fn () => $owner);
$is('no new links: taking one back still works', '', $no(fn () => $may->invoke(new SharesController, $request, $server)));
DB::rollBack();

// Two at the same moment, one place.
$limit(['links' => $there + 1]);
$answers = $twice(fn () => $counted->invoke(new SharesController, $server, function () use ($share): void {
    usleep(300_000);
    $share();
}));
$made1 = $mine()->count();
$mine()->delete();
$is('two at once: one gets it', [false, true], $answers);
$is('two at once: one link', 1, $made1);
$end();
