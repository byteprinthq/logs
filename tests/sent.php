<?php

// Part of panel.php: logs at mclo.gs that are over here, until they are gone there. A stand-in answers, the real one is never asked.
declare(strict_types=1);

use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Logs\Sent;
use Logs\Share;
use Logs\StillThere;
use Pterodactyl\Events\Extensions\ExtensionRemoving;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;

Sent::query()->where('server_id', $server->id)->delete();
$sub = Pterodactyl\Models\Subuser::query()->where('user_id', $full->id)->where('server_id', $server->id)->first()
    ?? Pterodactyl\Models\Subuser::query()->create(['user_id' => $full->id, 'server_id' => $server->id, 'permissions' => ['websocket.connect', 'file.read', 'file.read-content', 'ext.logs.share']]);
$asked2 = [];
$answers = [];   // the number of a log => what the stand-in says to it
$other = ['{"success":true}', 200, []];
Http::swap(new Factory);
Http::fake(function ($request) use (&$asked2, &$answers, &$other, $node) {
    if ($node($request)) {
        return null;
    }
    $id = basename($request->url());
    $asked2[] = [$id, $request->header('Authorization')[0] ?? ''];
    $say = array_key_exists($id, $answers) ? $answers[$id] : $other;

    return $say === null ? throw new Illuminate\Http\Client\ConnectionException('time is over') : Http::response(...$say);
});
$no = ['{"success":false,"error":"no"}', 403, []];
$share = fn (string $id, array $more = []): Share => Share::query()->forceCreate($more + ['server_id' => $server->id, 'user_id' => $full->id, 'path' => "logs/$id.log", 'address' => ['link' => "https://mclo.gs/$id", 'id' => $id, 'token' => "key-$id"], 'text' => (string) gzencode('x'), 'lines' => 1, 'size' => 1, 'counts' => [], 'ends_at' => now()->addDays(3), 'created_at' => now()]);
$over = fn (string $id): Sent => $share($id)->finish('time');
$there = fn (): array => Sent::query()->where('server_id', $server->id)->orderBy('id')->get()->map(fn (Sent $one): string => $one->address['id'])->all();
$clear = function () use ($server, &$asked2): void {
    Share::query()->where('server_id', $server->id)->delete();
    Sent::query()->where('server_id', $server->id)->delete();
    $asked2 = [];
};
$clean = fn () => Artisan::call('logs:clean');

// Refused for good, in front of a good one.
$five = array_map(fn (int $n): string => "never$n", range(1, 5));
array_map($over, [...$five, 'good1']);
$answers = array_fill_keys($five, $no);
$clean();
$is('five refused ones, and the good one goes in the same run', [$five, 6], [$there(), count($asked2)]);
$is('with its own key', ['good1', 'Bearer key-good1'], end($asked2));
$is('the key is not to be read in the table', 0, DB::table('logsx_sent')->where('address', 'like', '%key-%')->orWhere('address', 'like', '%mclo%')->count());
$clean();
$is('refused ones are asked for again after an hour, not at once', 6, count($asked2));
$is('counted in the table', [1, 1, 1, 1, 1], Sent::query()->where('server_id', $server->id)->pluck('tries')->all());
Sent::query()->update(['next_at' => null]);
$over('late');
$clean();
$is('one never asked for comes first', 'late', $asked2[6][0]);

// Everybody gets a turn, however many are refused.
$clear();
$many = array_map(fn (int $n): string => "many$n", range(1, 12));
array_map($over, [...$many, 'good2']);
$answers = array_fill_keys($many, $no);
$clean();
$clean();
$is('more refused ones than one run takes', $many, $there());

// They ask for a pause.
$clear();
array_map($over, ['wait1', 'good3']);
$answers = ['wait1' => ['', 429, ['Retry-After' => '7200']]];
$clean();
$is('429: it stops, and rests as long as they say', [1, 2, true], [count($asked2), count($there()), abs(now()->addSeconds(7200)->diffInSeconds(Sent::query()->where('server_id', $server->id)->max('rest_until'))) < 20]);
$is('that is no refusal', 0, (int) Sent::query()->where('server_id', $server->id)->max('tries'));
$clean();
$is('and nobody is asked before', 1, count($asked2));
$id = $share('later')->id;
$is('withdrawn during a pause: over here, nobody asked, nothing claimed', [202, 1], [$ask($full, 'DELETE', "/shares/$id"), count($asked2)]);
foreach ([['date', gmdate('D, d M Y H:i:s \G\M\T', time() + 3600), 3600], ['senseless', 'soon', 900], ['far too long', '99999999999', 7 * 86400], ['nothing', '', 900], ['in the past', '0', 60]] as [$how, $after, $want]) {
    Sent::query()->update(['rest_until' => null, 'next_at' => null]);
    Sent::query()->where('server_id', $server->id)->where('path', '!=', 'logs/wait1.log')->update(['next_at' => now()->addDay()]);
    $answers = ['wait1' => ['', 503, ['Retry-After' => $after]]];
    $clean();
    $is("Retry-After, $how", true, abs(now()->addSeconds($want)->diffInSeconds(Sent::query()->where('server_id', $server->id)->max('rest_until'))) < 20);
}

// Nobody answers at all.
$clear();
array_map($over, ['silent1', 'silent2', 'silent3']);
$answers = ['silent1' => null, 'silent2' => null, 'silent3' => null];
$clean();
$is('no answer: one question, then a rest, and all keys stay', [1, 3, true], [count($asked2), count($there()), Sent::rests()]);

// Gone there.
$clear();
array_map($over, ['gone404', 'gone410']);
$answers = ['gone404' => ['', 404, []], 'gone410' => ['', 410, []]];
$clean();
$is('404 and 410 mean gone', [], $there());

// An answer that is no yes.
$clear();
array_map($over, ['html', 'false200']);
$answers = ['html' => ['<html>ok</html>', 200, []], 'false200' => ['{"success":false}', 200, []]];
$clean();
$is('only a clear yes counts', ['html', 'false200'], $there());

// The panel was off for 40 days, and its cache was emptied.
$clear();
$answers = [];
$share('old40', ['ends_at' => now()->subDays(40), 'created_at' => now()->subDays(130)]);
$other = $no;
$clean();
$is('after 40 days off the first try is made, and a no does not lose the key', [['old40'], 1, null], [$there(), count($asked2), Sent::query()->where('server_id', $server->id)->value('given_up_at')]);
$other = ['{"success":true}', 200, []];
Sent::query()->where('server_id', $server->id)->update(['next_at' => null]);
$clean();
$is('and the next yes deletes it', [], $there());

// Given up only after enough real tries over enough days.
$clear();
$mail = new Illuminate\Support\Testing\Fakes\NotificationFake;
Notification::swap($mail);
$other = $no;
$row = $over('stuck');
$set = fn (array $to): int => Sent::query()->whereKey($row->id)->update($to);
$set(['tries' => 25, 'first_try_at' => now()->subDays(3)]);
$clean();
$is('many tries in few days are not enough', null, $row->fresh()->given_up_at);
$set(['tries' => 3, 'first_try_at' => now()->subDays(90), 'next_at' => null]);
$clean();
$is('many days with few tries are not enough', null, $row->fresh()->given_up_at);
$set(['tries' => 19, 'first_try_at' => now()->subDays(31), 'next_at' => null]);
$log = storage_path('logs/laravel-'.now()->toDateString().'.log');
$size = is_file($log) ? filesize($log) : 0;
$clean();
$is('both: given up, and the key stays', [true, ['stuck']], [$row->fresh()->given_up_at !== null, $there()]);
clearstatcache();
$is('the log of the panel names the address, not the key', [true, false], (fn (string $new): array => [str_contains($new, 'https://mclo.gs/stuck'), str_contains($new, 'key-stuck')])(is_file($log) ? substr((string) file_get_contents($log), $size) : ''));
$is('the person and the administrators get a word', [1, true], [$mail->sent($full, StillThere::class)->count(), $mail->sent(User::query()->where('root_admin', true)->orderBy('id')->first(), StillThere::class)->count() === 1]);
$is('with the address', true, str_contains((string) json_encode($mail->sent($full, StillThere::class)->first()->toMail()->toArray(), JSON_UNESCAPED_SLASHES), 'https://mclo.gs/stuck'));
$asked2 = [];
$set(['next_at' => null]);
$clean();
$is('no longer asked for by itself', 0, count($asked2));

// What people see.
$is('the page says it still lies there', [200, 'stuck', true, 'time'], [$ask($full, 'GET', '/shares'), basename((string) $json('open.0.link')), $json('open.0.left'), $json('open.0.reason')]);
$is('no key in the answer', false, str_contains((string) $last->getContent(), 'key-stuck'));
$base = '/api/admin/extensions/logs';
$is('only administrators see all', [403, 403], [$send('GET', $base, $full), $send('POST', "$base/$row->id", $full)]);
$is('an administrator sees it', [200, true], [$send('GET', $base, $admin), in_array('https://mclo.gs/stuck', array_column($json('open'), 'link'), true)]);
$is('a try by hand that is refused', [502, 1], [$send('POST', "$base/$row->id", $admin), count($asked2)]);
$other = ['{"success":true}', 200, []];
$is('a try by hand that works', [204, []], [$send('POST', "$base/$row->id", $admin), $there()]);

// Withdrawing: what the page is told before and after.
$clear();
$id = $share('press1')->id;
$is('works now', ['press1', 0], [(function () use ($ask, $json, $full): string {
    $ask($full, 'GET', '/shares');

    return basename((string) $json('shares.0.link'));
})(), count($json('open'))]);
$other = $no;
$is('refused there: 202, not "deleted"', 202, $ask($full, 'DELETE', "/shares/$id"));
$ask($full, 'GET', '/shares');
$is('no link that works, one still to be deleted', [[], 'withdrawn', false], [$json('shares'), $json('open.0.reason'), $json('open.0.left')]);
$is('the activity does not claim it is gone', 'logs:asked', Pterodactyl\Models\ActivityLog::query()->where('actor_id', $full->id)->latest('id')->value('event'));
$id = $share('press2')->id;
$other = ['{"success":true}', 200, []];
$is('deleted there: 204', 204, $ask($full, 'DELETE', "/shares/$id"));

// The right is lost: out of the list of the people, but not lost.
$clear();
$sub->fresh()->update(['permissions' => ['websocket.connect', 'file.read', 'file.read-content', 'ext.logs.share']]);
$share('lost');
$sub->fresh()->update(['permissions' => ['file.read']]);
$is('at once it is to be deleted, with the reason', ['right', 0], [Sent::query()->where('server_id', $server->id)->value('reason'), Share::query()->where('server_id', $server->id)->count()]);
$sub->fresh()->update(['permissions' => ['websocket.connect', 'file.read', 'file.read-content', 'ext.logs.share']]);
$ask($full, 'GET', '/shares');
$is('not in the list of the people', [], $json('open'));
$send('GET', $base, $admin);
$is('but an administrator sees it', true, in_array('right', array_column($json('open'), 'reason'), true));

// The account is deleted.
$clear();
$run2 = 'logsx-'.Str::lower(Str::random(6));
$person = User::factory()->create(['username' => $run2, 'root_admin' => false]);
$share('account', ['user_id' => $person->id]);
Sent::of(Share::query()->where('server_id', $server->id)->first());
$person->delete();
$is('the account goes, the key stays', [['account'], 'person', $run2], [$there(), Sent::query()->where('server_id', $server->id)->value('reason'), Sent::query()->where('server_id', $server->id)->value('by')]);
$clean();
$is('and is used', [[], ['account', 'Bearer key-account']], [$there(), end($asked2)]);

// The server is deleted: here only the row, inside a transaction, the real way comes at the end of panel.php.
$clear();
$copy = $server->replicate();
$copy->forceFill(['uuid' => (string) Str::uuid(), 'uuidShort' => Str::random(8), 'external_id' => null, 'allocation_id' => null, 'name' => 'Logs gone']);
try {
    $copy->save();
} catch (Throwable) {
    $copy->forceFill(['allocation_id' => Pterodactyl\Models\Allocation::query()->whereNull('server_id')->value('id')])->save();
}
$share('server1', ['server_id' => $copy->id]);
Share::query()->where('server_id', $copy->id)->get()->each(fn (Share $one) => Sent::of($one));
$local = $share('x', ['server_id' => $copy->id, 'address' => ['link' => 'here'], 'hash' => hash('sha256', $run2)]);
$copy->delete();
$is('the server goes: all links end at once, the key stays', [0, 'server', 'Logs gone'], [Share::query()->whereIn('id', [$local->id])->orWhere('server_id', $copy->id)->count(), Sent::query()->where('server_id', $copy->id)->value('reason'), Sent::query()->where('server_id', $copy->id)->value('server')]);
$clean();
$is('and is used after it', [0, 'server1'], [Sent::query()->where('server_id', $copy->id)->count(), end($asked2)[0]]);

// Gone past the panel, for example under an older version: found, and not lost.
$share('past');
Sent::of(Share::query()->where('server_id', $server->id)->first());
DB::table('logsx_shares')->where('server_id', $server->id)->delete();
$other = $no;
$clean();
$is('a link that is gone without a word', 'time', Sent::query()->where('server_id', $server->id)->value('reason'));

// The migration, with rows of 1.0.3, twice.
$clear();
$share('row1');
$share('row2', ['ends_at' => now()->subDays(50)]);
$share('nokey', ['address' => ['link' => 'https://mclo.gs/nokey', 'id' => 'nokey', 'token' => '']]);
$share('here', ['address' => ['link' => 'here'], 'hash' => hash('sha256', 'here'.$run2)]);
$migration = require glob(dirname(__DIR__).'/database/migrations/*_create_logsx_sent_table.php')[0];
$migration->up();
$migration->up();
$is('open rows of 1.0.3 are taken over once', ['row1', 'row2'], $there());
$is('with the name of the server and the person', [$server->name, $full->username], array_values(Sent::query()->where('server_id', $server->id)->first()->only(['server', 'by'])));
$migration->down();
$is('undoing it keeps the keys', 2, count($there()));

// Removing the extension while something lies there.
Cache::forget('logs:going');
$old = DB::table('extensions')->where('identifier', 'logs')->value('created_at');
DB::table('extensions')->where('identifier', 'logs')->update(['created_at' => now()->subDay()]);
$manifest = (new ReflectionClass(Pterodactyl\Services\Extensions\ExtensionManifest::class))->newInstanceWithoutConstructor();
(new ReflectionProperty($manifest, 'id'))->setValue($manifest, 'logs');
$leave = function () use ($manifest): string {
    try {
        event(new ExtensionRemoving($manifest));

        return 'goes';
    } catch (Pterodactyl\Exceptions\Extensions\InvalidExtensionException $no) {
        return $no->getMessage();
    }
};
$first = $leave();
$is('it says how many lie there, and goes the second time', [1, 'goes'], [preg_match('~mclo\.gs: [1-9]\d*\..*15 minutes~', $first), $leave()]);
Cache::forget('logs:going');
DB::table('extensions')->where('identifier', 'logs')->update(['created_at' => now()]);
$is('nothing stands in the way of taking a fresh install out again', 'goes', $leave());
DB::table('extensions')->where('identifier', 'logs')->update(['created_at' => $old]);
$clear();
$is('without shared logs nothing is waiting', Share::query()->exists() || Sent::query()->whereNull('given_up_at')->exists(), Logs\CleanCommand::waits());
$fake([['success' => false], 500]);
// panel.php deletes the server itself after this, the way the panel does it.
Sent::of($share('atlast'));
