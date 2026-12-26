<?php

// Every route through the real panel and a real node, on a server of its own that is deleted again. mclo.gs is never asked: its answers are made up here.
// docker cp . <panel>:/tmp/logs-ext && docker exec -u <web user> <panel> php /tmp/logs-ext/tests/panel.php
declare(strict_types=1);

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Logs\Sent;
use Logs\Share;
use Pterodactyl\Contracts\Servers\CreatesServers;
use Pterodactyl\Contracts\Servers\DeletesServers;
use Pterodactyl\Facades\Daemon;
use Pterodactyl\Facades\Extensions;
use Pterodactyl\Models\ActivityLog;
use Pterodactyl\Models\Allocation;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\Subuser;
use Pterodactyl\Models\User;

require '/app/vendor/autoload.php';
$app = require '/app/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();
$app->bind(Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class, fn () => new class
{
    public function handle($request, $next)
    {
        return $next($request);
    }
});

$wrong = $asked = 0;
$is = function (string $what, mixed $want, mixed $got) use (&$wrong, &$asked): void {
    $asked++;
    if ($want !== $got) {
        $wrong++;
        echo "WRONG $what: wanted ", json_encode($want, JSON_UNESCAPED_UNICODE), ', got ', substr((string) json_encode($got, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR), 0, 500), "\n";
    }
};
$last = null;
$send = function (string $method, string $url, ?User $user = null, array $body = [], array $headers = []) use ($app, $kernel, &$last): int {
    $app->forgetScopedInstances();
    $request = Request::create($url, $method, $method === 'GET' ? $body : [], server: $headers + ['HTTP_ACCEPT' => 'application/json', 'CONTENT_TYPE' => 'application/json'], content: $method === 'GET' ? null : json_encode($body));
    $app->instance('request', $request);
    $app['auth']->forgetGuards();
    if ($user) {
        $app['auth']->guard('web')->setUser($user->fresh());
    }
    $last = $kernel->handle($request);
    if ($last->getStatusCode() >= 500 && ! str_contains((string) $last->getContent(), 'mclo.gs')) {
        echo "{$last->getStatusCode()} $url: ", substr((string) $last->getContent(), 0, 600), "\n";
    }

    return $last->getStatusCode();
};
$ask = function (?User $user, string $method, string $path, array $body = []) use ($send, &$server): int {

    return $send($method, "/api/client/servers/$server->uuid/extensions/logs$path", $user, $body);
};
$json = function (?string $key = null) use (&$last): mixed {
    return data_get(json_decode((string) $last->getContent(), true), $key);
};

// Nothing in here ever asks an address outside: only the panel's own nodes are real, every other answer is made up.
$nodes = Pterodactyl\Models\Node::query()->pluck('fqdn')->all();
$node = fn ($request): bool => in_array(parse_url($request->url(), PHP_URL_HOST), $nodes, true);
$gone = [];
$fake = function (array $answers) use (&$gone, $node): void {
    Http::swap(new Factory);
    Http::fake(function ($request) use ($answers, &$gone, $node) {
        if ($node($request)) {
            return null;
        }
        $gone[] = [$request->method(), $request->url(), $request->data()['content'] ?? null, $request->header('Authorization')[0] ?? null];

        return Http::response(...$answers);
    });
};
$fake([['success' => false], 500]);

$admin = User::query()->where('username', 'admin')->firstOrFail();
// Names of its own for every run, so that two runs on one panel do not delete each other's things.
$run = 'logs-'.strtolower(Str::random(8));
$person = fn (string $name): User => User::query()->forceCreate(['uuid' => (string) Str::uuid(), 'username' => "$run-$name", 'email' => "$run-$name@example.test", 'name_first' => 'Logs', 'name_last' => $name, 'password' => Str::random(60), 'language' => 'en', 'root_admin' => false]);
[$full, $reader, $lister, $sharer, $stranger] = array_map($person, ['full', 'reader', 'lister', 'sharer', 'stranger']);
$server = app(CreatesServers::class)->create(['name' => $run, 'description' => '', 'owner_id' => $admin->id, 'egg_id' => Egg::query()->where('name', 'Test game')->value('id'), 'image' => '~byteprint-game:1', 'startup' => 'python /game.py', 'environment' => [],
    'memory' => 128, 'swap' => 0, 'disk' => 500, 'io' => 500, 'cpu' => 50, 'database_limit' => 0, 'allocation_limit' => 1, 'backup_limit' => 0, 'allocation_id' => Allocation::query()->whereNull('server_id')->value('id')]);
$settings = Extensions::settings('logs');
$keys = ['places', 'megabytes', 'hint', 'own_rules', 'share_on', 'share_days', 'mclogs', 'repairs'];
$before = collect($keys)->mapWithKeys(fn ($key) => [$key => $settings->get($key)]);

try {
    for ($wait = 0; $wait < 60 && $server->fresh()->status !== null; $wait++) {
        sleep(1);
    }
    $server = $server->fresh();
    $is('installed', null, $server->status);
    $settings->setMany(['places' => [], 'megabytes' => 50, 'hint' => true, 'own_rules' => '', 'share_on' => true, 'share_days' => 30, 'mclogs' => false]);
    foreach ([[$full, ['file.read', 'file.read-content', 'websocket.connect', 'ext.logs.share']], [$reader, ['file.read', 'file.read-content']], [$lister, ['file.read', 'websocket.connect']], [$sharer, ['ext.logs.share', 'websocket.connect']]] as [$user, $rights]) {
        Subuser::query()->forceCreate(['user_id' => $user->id, 'server_id' => $server->id, 'permissions' => $rights]);
    }
    $files = Daemon::server($server)->files();
    $write = fn (string $path, string $text) => $files->putContent($path, $text);
    $log = "[12:00:00] [Server thread/INFO]: Starting minecraft server version 26.4.1\n[12:00:01] [Server thread/INFO]: Steve[/203.0.113.7:51234] logged in\n[12:00:02] [Auth/INFO]: password=S3cretWord\n[12:00:03] [Server thread/INFO]: <b>&amp;<script>alert(1)</script>\n[12:00:04] [Server thread/WARN]: **** FAILED TO BIND TO PORT!\n";
    $write('/logs/old.log.gz', (string) gzencode(str_repeat("[11:00:00] [Server thread/INFO]: an old line\n", 5000)."[11:59:59] [Server thread/ERROR]: the end\n"));
    $write('/crash-reports/crash-1.txt', "---- Minecraft Crash Report ----\njava.lang.IllegalStateException: hello\n\tat a.b.C(D.java:1)\n");
    $write('/server.properties', "rcon.password=other\n");
    $write('/data/deep/own.txt', "my own log\n");
    sleep(1);
    $write('/logs/latest.log', $log);

    // Who may what.
    $is('nobody', 401, $ask(null, 'GET', '/'));
    $is('stranger', 404, $ask($stranger, 'GET', '/'));
    foreach (['/' => [], '/read' => ['path' => 'logs/latest.log'], '/find' => ['path' => 'logs/latest.log', 'text' => 'x'], '/check' => []] as $path => $body) {
        $is("lists only: $path", 403, $ask($lister, 'GET', $path, $body));
        $is("shares only: $path", 403, $ask($sharer, 'GET', $path, $body));
        $is("reads: $path", 200, $ask($reader, 'GET', $path, $body));
        $is("admin: $path", 200, $ask($admin, 'GET', $path, $body));
    }
    foreach ([$reader, $sharer, $lister] as $user) {
        $is("no list of links: $user->username", 403, $ask($user, 'GET', '/shares'));
        $is("no preview: $user->username", 403, $ask($user, 'POST', '/shares', ['path' => 'logs/latest.log']));
    }

    // Finding.
    $ask($reader, 'GET', '/', ['fresh' => 1]);
    $paths = array_column($json('files'), 'kind', 'path');
    $is('found', ['log', 'log', 'crash'], [$paths['logs/latest.log'] ?? null, $paths['logs/old.log.gz'] ?? null, $paths['crash-reports/crash-1.txt'] ?? null]);
    $is('nothing else', [false, false], [isset($paths['server.properties']), isset($paths['data/deep/own.txt'])]);
    $is('newest first', 'logs/latest.log', $json('files.0.path'));
    $is('a reader is offered neither console nor sharing', [false, null], [$json('console'), $json('share')]);
    $ask($full, 'GET', '/');
    $is('full', [true, ['days' => 30, 'mclogs' => false, 'most' => 50, 'open' => 0, 'waiting' => 0]], [$json('console'), $json('share')]);

    // Reading.
    $ask($reader, 'GET', '/read', ['path' => 'logs/latest.log']);
    $is('all of it', [0, strlen($log), strlen($log), 5, 'iiiiw', false], [$json('from'), $json('to'), $json('size'), count($json('lines')), $json('marks'), $json('open')]);
    $ask($reader, 'GET', '/read', ['path' => 'logs/latest.log', 'from' => strlen($log)]);
    $is('nothing new', [[], strlen($log)], [$json('lines'), $json('to')]);
    $files->putContent('/logs/latest.log', $log."[12:00:05] [Server thread/INFO]: new\n");
    $ask($reader, 'GET', '/read', ['path' => 'logs/latest.log', 'from' => strlen($log)]);
    $is('new line', ['[12:00:05] [Server thread/INFO]: new'], $json('lines'));
    $files->putContent('/logs/latest.log', "[12:10:00] [Server thread/INFO]: short\n");
    $ask($reader, 'GET', '/read', ['path' => 'logs/latest.log', 'from' => strlen($log)]);
    $is('begun anew', [true, 1], [$json('afresh'), count($json('lines'))]);
    $files->putContent('/logs/latest.log', $log);
    $ask($reader, 'GET', '/read', ['path' => 'logs/latest.log', 'at' => 100, 'bytes' => 1024]);
    $is('around a place', 0, $json('from'));
    $ask($reader, 'GET', '/read', ['path' => 'logs/old.log.gz', 'bytes' => 4096]);
    $end = array_slice($json('lines'), -1)[0];
    $is('packed, from its end', ['[11:59:59] [Server thread/ERROR]: the end', true, $json('size')], [$end, $json('from') > 0, $json('to')]);
    $to = $json('from');
    $ask($reader, 'GET', '/read', ['path' => 'logs/old.log.gz', 'to' => $to, 'bytes' => 4096]);
    $is('packed, the part above', [$to, true], [$json('to'), $json('from') < $to && $json('from') > $to - 4200]);
    $is('console needs its right', 403, $ask($reader, 'GET', '/read', ['path' => 'console']));
    $is('console', 200, $ask($full, 'GET', '/read', ['path' => 'console']));

    // What is no log is not read, however it is written.
    foreach (['server.properties', '/server.properties', 'logs/../server.properties', '../../etc/passwd', 'logs/latest.log/../../server.properties', 'logs/none/../../server.properties', "logs/\0.log", 'logs', '.trash/logs/latest.log', 'data/deep/own.txt'] as $path) {
        $is("not read: $path", true, in_array($ask($admin, 'GET', '/read', ['path' => $path]), [404, 422], true));
        $is("not shared: $path", true, in_array($ask($admin, 'POST', '/shares', ['path' => $path]), [404, 422], true));
    }
    $is('gone', 404, $ask($reader, 'GET', '/read', ['path' => 'logs/none.log']));
    foreach ([[], ['path' => ['a']], ['path' => 'logs/latest.log', 'from' => -1], ['path' => 'logs/latest.log', 'from' => 'x'], ['path' => 'logs/latest.log', 'from' => 1, 'to' => 2], ['path' => 'logs/latest.log', 'bytes' => 999_999_999]] as $n => $bad) {
        $is("bad question $n", 422, $ask($reader, 'GET', '/read', $bad));
    }
    $settings->setMany(['places' => ['Test game: data/*/*.txt']]);
    $is('a place of the owner', 200, $ask($reader, 'GET', '/read', ['path' => 'data/deep/own.txt']));
    $settings->setMany(['places' => ['Other egg: data/*/*.txt']]);
    $is('of another egg', 404, $ask($reader, 'GET', '/read', ['path' => 'data/deep/own.txt']));

    // Searching.
    $ask($reader, 'GET', '/find', ['path' => 'logs/old.log.gz', 'text' => 'THE END']);
    $is('one hit in a packed file', [1, 5001], [$json('found'), $json('hits.0.line')]);
    $ask($reader, 'GET', '/find', ['path' => 'logs/latest.log', 'problems' => 1]);
    $is('problems', [1, 5], [$json('found'), $json('hits.0.line')]);
    $is('no question', 422, $ask($reader, 'GET', '/find', ['path' => 'logs/latest.log']));
    $is('two lines', 422, $ask($reader, 'GET', '/find', ['path' => 'logs/latest.log', 'text' => "a\nb"]));
    $ask($reader, 'GET', '/find', ['path' => 'logs/latest.log', 'text' => '.*(']);
    $is('signs are only signs', 0, $json('found'));

    // What went wrong.
    $ask($reader, 'GET', '/check');
    $is('port', ['port-taken', 'stop', 'logs/latest.log'], [$json('found.0.id'), $json('found.0.level'), $json('found.0.path')]);
    $is('its line', strpos($log, '[12:00:04]'), $json('found.0.at'));
    $english = $json('found.0.title');
    $reader->forceFill(['language' => 'ar'])->save();
    $ask($reader, 'GET', '/check');
    $is('in the language of the person', true, preg_match('~\p{Arabic}~u', (string) $json('found.0.title')) === 1 && $english !== $json('found.0.title'));
    $reader->forceFill(['language' => 'zh'])->save();
    $ask($reader, 'GET', '/check');
    $is('Chinese, too', 1, preg_match('~\p{Han}~u', (string) $json('found.0.title')));
    $reader->forceFill(['language' => 'en'])->save();
    $settings->setMany(['hint' => false]);
    $ask($reader, 'GET', '/check', ['hint' => 1]);
    $is('hint is off', [], $json('found'));
    $ask($reader, 'GET', '/check');
    $is('the page still says it', 'port-taken', $json('found.0.id'));
    $settings->setMany(['own_rules' => json_encode([['id' => 'mine', 'level' => 'stop', 'match' => 'my own (?<name>\w+)', 'title' => 'Own :name', 'do' => 'Do it.', 'test' => ['my own log']]]), 'places' => ['*: data/*/*.txt']]);
    $ask($reader, 'GET', '/check', ['path' => 'data/deep/own.txt']);
    $is('own rule', 'mine', $json('found.0.id'));
    $settings->setMany(['own_rules' => '', 'places' => [], 'hint' => true]);

    // Reading is written down once.
    $read = fn (): int => ActivityLog::query()->where('event', 'server:file.read')->where('actor_id', $reader->id)->where('properties', 'like', '%latest.log%')->count();
    $is('reading is in the activity', 1, $read());

    // Sharing.
    $is('preview', 200, $ask($full, 'POST', '/shares', ['path' => 'logs/latest.log', 'words' => ['Steve']]));
    $id = $json('id');
    $text = $json('text');
    $is('cleaned', [false, false, false], [str_contains($text, '203.0.113.7'), str_contains($text, 'S3cretWord'), str_contains($text, 'Steve')]);
    $is('counts', ['address' => 1, 'password' => 1, 'word' => 1], collect($json('counts'))->sortKeys()->all());
    $is('no address yet', 0, Share::query()->where('server_id', $server->id)->whereNotNull('hash')->count());
    $is('not somebody else\'s preview', 404, $ask($admin, 'POST', "/shares/$id/open", ['hours' => 1]));
    $is('too long', 422, $ask($full, 'POST', "/shares/$id/open", ['hours' => 721]));
    $is('no time', 422, $ask($full, 'POST', "/shares/$id/open"));
    $is('mclo.gs is off', 403, $ask($full, 'POST', "/shares/$id/send"));
    $is('open', 200, $ask($full, 'POST', "/shares/$id/open", ['hours' => 24]));
    $link = (string) $json('link');
    $is('a long address', 1, preg_match('~/extensions/logs/[A-Za-z0-9]{43}$~', $link));
    $key = substr($link, -43);
    $is('the address is not in the database', 0, Share::query()->where('id', $id)->where(fn ($q) => $q->where('hash', $key)->orWhere('address', 'like', "%$key%"))->count());
    $is('opened again it is the same link', [200, $link], [$ask($full, 'POST', "/shares/$id/open", ['hours' => 24]), $json('link')]);
    $is('written down', 1, ActivityLog::query()->where('actor_id', $full->id)->where('event', 'like', '%shar%')->count() + ActivityLog::query()->where('actor_id', $full->id)->where('event', 'like', '%logs%')->where('event', 'not like', '%shar%')->count());

    // The page of a guest.
    $is('guest', 200, $send('GET', "/extensions/logs/$key", headers: ['HTTP_ACCEPT' => 'text/html', 'HTTP_ACCEPT_LANGUAGE' => 'ar']));
    $page = (string) $last->getContent();
    $is('no script of the log', [false, true], [str_contains($page, '<script'), str_contains($page, '&lt;script&gt;')]);
    $is('right to left', true, str_contains($page, 'dir="rtl"'));
    $is('sealed', [true, true, 'DENY'], [str_contains((string) $last->headers->get('Content-Security-Policy'), "default-src 'none'"), str_contains((string) $last->headers->get('X-Robots-Tag'), 'noindex'), $last->headers->get('X-Frame-Options')]);
    $is('no cookies', [], $last->headers->getCookies());
    $is('plain', [200, $text], [$send('GET', "/extensions/logs/$key/raw"), $last->getContent()]);
    $is('as text', 'text/plain; charset=utf-8', $last->headers->get('Content-Type'));
    $is('wrong address', 404, $send('GET', '/extensions/logs/'.str_repeat('a', 43)));
    $send('GET', '/extensions/logs/abc');
    $is('half an address shows no log', false, str_contains((string) $last->getContent(), 'FAILED TO BIND'));
    $is('but our own page', [404, true], [$last->getStatusCode(), str_contains((string) $last->getContent(), 'This log is not here')]);
    $is('the same for its text', 404, $send('GET', '/extensions/logs/abc/raw'));
    $settings->setMany(['share_on' => false]);
    $is('switched off', [404, 403], [$send('GET', "/extensions/logs/$key"), $ask($full, 'GET', '/shares')]);
    $settings->setMany(['share_on' => true]);

    // Withdrawing.
    $ask($full, 'GET', '/shares');
    $is('list', [$link, "$run-full"], [$json('shares.0.link'), $json('shares.0.by')]);
    $is('not without the right', 403, $ask($reader, 'DELETE', "/shares/$id"));
    $other = Server::query()->where('id', '!=', $server->id)->first();
    $is('not over another server', 404, $send('DELETE', "/api/client/servers/$other->uuid/extensions/logs/shares/$id", $admin));
    $is('withdrawn', 204, $ask($admin, 'DELETE', "/shares/$id"));
    $is('ends at once', 404, $send('GET', "/extensions/logs/$key"));
    $ask($full, 'POST', '/shares', ['path' => 'logs/latest.log']);
    $id = $json('id');
    $ask($full, 'POST', "/shares/$id/open", ['hours' => 1]);
    $key = substr((string) $json('link'), -43);
    Share::query()->whereKey($id)->update(['ends_at' => now()->subMinute()]);
    $is('its time is over', 404, $send('GET', "/extensions/logs/$key"));
    Artisan::call('logs:clean');
    $is('and it is deleted', false, Share::query()->whereKey($id)->exists());

    // mclo.gs, with made up answers.
    $settings->setMany(['mclogs' => true]);
    $ask($full, 'POST', '/shares', ['path' => 'logs/latest.log']);
    [$id, $text] = [$json('id'), $json('text')];
    $fake([['success' => false, 'error' => 'no'], 200]);
    $is('they say no', 502, $ask($full, 'POST', "/shares/$id/send"));
    $fake([['success' => true, 'id' => 'aBc123', 'url' => 'https://evil.example/x', 'token' => 'tok'], 200]);
    $is('they say yes', 200, $ask($full, 'POST', "/shares/$id/send"));
    $is('the link is theirs', ['https://mclo.gs/aBc123', true], [$json('link'), $json('outside')]);
    $sent = array_values(array_filter($gone, fn ($one) => $one[0] === 'POST'));
    $is('only the cleaned text left', [rtrim($text, "\n"), 'https://api.mclo.gs/1/log'], [rtrim((string) end($sent)[2], "\n"), end($sent)[1]]);
    $fake([['success' => false], 500]);
    $is('not deleted there: over here, and the key is kept', [202, false, 1], [$ask($full, 'DELETE', "/shares/$id"), Share::query()->whereKey($id)->exists(), Sent::query()->where('server_id', $server->id)->where('reason', 'withdrawn')->count()]);
    $fake([['success' => true], 200]);
    Sent::query()->update(['rest_until' => null, 'next_at' => null]);
    Artisan::call('logs:clean');
    $is('later it is deleted there', 0, Sent::query()->where('server_id', $server->id)->count());
    $is('with the key', ['DELETE', 'https://api.mclo.gs/1/log/aBc123', null, 'Bearer tok'], end($gone));

    // Sending: one at a time, and what is there is remembered until it is gone there.
    $new = function (?User $user = null) use ($ask, $json, $full): int {
        $ask($user ?? $full, 'POST', '/shares', ['path' => 'logs/latest.log']);

        return (int) $json('id');
    };
    $posts = function () use (&$gone): int {
        return count(array_filter($gone, fn (array $one): bool => $one[0] === 'POST'));
    };
    $id = $new();
    $before2 = $posts();
    $held = null;
    Http::swap(new Factory);
    Http::fake(function ($request) use (&$gone, &$held, $id, $node) {
        if ($node($request)) {
            return null;
        }
        $gone[] = [$request->method(), $request->url(), null, null];
        $held = ! Illuminate\Support\Facades\Cache::lock("logs:share:$id", 1)->get();

        return Http::response(['success' => true, 'id' => 'twice1', 'token' => 'tok2']);
    });
    $is('sent twice', [200, 200], [$ask($full, 'POST', "/shares/$id/send"), $ask($full, 'POST', "/shares/$id/send")]);
    $is('is one text there', [1, 'https://mclo.gs/twice1', true], [$posts() - $before2, $json('link'), $held]);
    $is('and no link here', 404, $ask($full, 'POST', "/shares/$id/open", ['hours' => 1]));
    Share::query()->whereKey($id)->update(['ends_at' => now()->subMinute()]);
    $fake([['success' => false], 500]);
    Artisan::call('logs:clean');
    $is('not deleted there: the key stays', ['time', true], [Sent::query()->where('server_id', $server->id)->value('reason'), Sent::rests()]);
    $count = count($gone);
    Artisan::call('logs:clean');
    $is('not asked again at once', $count, count($gone));
    Sent::query()->update(['rest_until' => null, 'next_at' => null]);
    $fake([['success' => true], 200]);
    Artisan::call('logs:clean');
    $is('later it is deleted there and here', [['DELETE', 'https://api.mclo.gs/1/log/twice1', null, 'Bearer tok2'], 0], [end($gone), Sent::query()->where('server_id', $server->id)->count()]);
    $id = $new();
    $fake([['success' => true, 'id' => 'nokey1'], 200]);
    $is('no key came with it, and it says so', [200, true], [$ask($full, 'POST', "/shares/$id/send"), $json('stays')]);
    $count = count($gone);
    $is('cannot be taken back', [422, 1], [$ask($full, 'DELETE', "/shares/$id"), preg_match('~no key~', (string) $json('message'))]);
    Share::query()->whereKey($id)->update(['ends_at' => now()->subMinute()]);
    Artisan::call('logs:clean');
    $is('its row goes without a question', [false, $count], [Share::query()->whereKey($id)->exists(), count($gone)]);
    $id = $new($admin);   // six times a minute for one person is the limit
    Http::swap(new Factory);
    Http::fake(fn ($request) => $node($request) ? null : throw new Illuminate\Http\Client\ConnectionException('time is over'));
    $is('no answer: it may be there', [502, 1], [$ask($admin, 'POST', "/shares/$id/send"), preg_match('~may lie there~', (string) $json('message'))]);
    $fake([['success' => false], 500]);

    // Pressed twice: one link.
    $id = $new();
    $ask($full, 'POST', "/shares/$id/open", ['hours' => 2]);
    $link = $json('link');
    $ask($full, 'POST', "/shares/$id/open", ['hours' => 2]);
    $is('one link', [true, $link], [strlen((string) $link) > 43, $json('link')]);
    $key = substr((string) $link, -43);

    // A suspended server: its links rest. The right is lost: they end for good.
    $is('open', 200, $send('GET', "/extensions/logs/$key"));
    $server->forceFill(['status' => Server::STATUS_SUSPENDED])->save();
    $is('suspended', [404, 404], [$send('GET', "/extensions/logs/$key"), $send('GET', "/extensions/logs/$key/raw")]);
    Artisan::call('logs:clean');
    $server->forceFill(['status' => null])->save();
    $is('and back', 200, $send('GET', "/extensions/logs/$key"));
    $sub = Subuser::query()->where('user_id', $full->id)->where('server_id', $server->id)->firstOrFail();
    $rights = $sub->permissions;
    // Past the panel, so that only the page itself and the cleaning can notice it.
    Subuser::query()->whereKey($sub->id)->update(['permissions' => json_encode(['file.read', 'file.read-content'])]);
    $is('without the right', 404, $send('GET', "/extensions/logs/$key"));
    $is('looking deletes nothing', true, Share::query()->whereKey($id)->exists());
    Artisan::call('logs:clean');
    Subuser::query()->whereKey($sub->id)->update(['permissions' => json_encode($rights)]);
    $is('over for good', [404, false], [$send('GET', "/extensions/logs/$key"), Share::query()->whereKey($id)->exists()]);
    foreach (['taken away' => fn () => $sub->fresh()->update(['permissions' => ['ext.logs.share']]), 'no longer one of the people' => fn () => $sub->fresh()->delete()] as $how => $lose) {
        $id = $new();
        $ask($full, 'POST', "/shares/$id/open", ['hours' => 2]);
        $key = substr((string) $json('link'), -43);
        $is("open, $how", 200, $send('GET', "/extensions/logs/$key"));
        $lose();
        $is("ends at once, $how", [404, false], [$send('GET', "/extensions/logs/$key"), Share::query()->whereKey($id)->exists()]);
        $sub->fresh()?->update(['permissions' => $rights]);
    }

    require __DIR__.'/repairs.php';

    // Names nearly right, and a line larger than a part.
    foreach (['LOGS/Latest.log', 'logs\\latest.log'] as $path) {
        $is("the right name is told: $path", [404, 1], [$ask($reader, 'GET', '/read', ['path' => $path]), preg_match('~logs/latest\.log~', (string) $json('message'))]);
    }
    $write('/logs/giant.log', "first\nstart ".str_repeat('x', 5_000_000)."\n");
    $ask($reader, 'GET', '/read', ['path' => 'logs/giant.log']);
    $is('a giant line', [1, 6, 1], [count((array) $json('lines')), $json('from'), preg_match('~^start x+ … \+\d+$~u', (string) $json('lines.0'))]);
    $is('has a preview', 200, $ask($admin, 'POST', '/shares', ['path' => 'logs/giant.log']));
    $write('/logs/latest.log', "[12:00:00] [Server thread/INFO]: abc\u{202E}gpj.exe\u{200F}\n");
    $ask($reader, 'GET', '/read', ['path' => 'logs/latest.log']);
    $is('direction is shown', '[12:00:00] [Server thread/INFO]: abc[U+202E]gpj.exe', $json('lines.0'));
    $ask($admin, 'POST', '/shares', ['path' => 'logs/latest.log']);
    $is('in the preview, too', "[12:00:00] [Server thread/INFO]: abc[U+202E]gpj.exe", $json('text'));

    // A pattern without an end, past the form.
    $settings->setMany(['own_rules' => json_encode([['id' => 'slow', 'level' => 'hint', 'match' => '(a|aa)+$', 'title' => 'x', 'do' => 'y', 'test' => ['aaa']]])]);
    $write('/logs/latest.log', str_repeat(str_repeat('a', 60)."!\n", 10_000));
    $start = microtime(true);
    $is('is left out and named', [200, ['slow'], true], [$ask($reader, 'GET', '/check', ['path' => 'logs/latest.log']), $json('slow'), microtime(true) - $start < 5]);
    $settings->setMany(['own_rules' => '']);

    // A web page saved instead of the program, as an egg's download does that does not follow a redirect.
    $write('/logs/latest.log', "Error: Invalid or corrupt jarfile bungeecord.jar\n");
    $write('/bungeecord.jar', "<html>\r\n<head><title>301 Moved Permanently</title></head>\r\n</html>\r\n");
    $ask($reader, 'GET', '/check', ['path' => 'logs/latest.log']);
    $is('a web page instead of the program is named', "The program file \u{2068}bungeecord.jar\u{2069} is a web page", $json('found.0.title'));
    $is('and the way out, where Versions is there', app(Pterodactyl\Services\Extensions\ExtensionRepository::class)->discovered()->has('versions'), str_contains((string) $json('found.0.do'), 'Versions'));
    $write('/bungeecord.jar', "PK\x03\x04cut off");
    $ask($reader, 'GET', '/check', ['path' => 'logs/latest.log']);
    $is('a cut off jar stays damaged', "The program file \u{2068}bungeecord.jar\u{2069} is damaged", $json('found.0.title'));

    // Settings are checked.
    $owner = $person('owner');
    $save = fn (array $values): int => $send('PATCH', '/api/admin/extensions/logs/settings', $owner, ['settings' => $values]);
    $is('settings are for administrators', 403, $save(['share_days' => 5]));
    $owner->forceFill(['root_admin' => true])->save();
    foreach ([['places' => ['no colon']], ['places' => ['*: server.properties']], ['places' => ['*: ../x.log']], ['places' => ['*: *']], ['places' => ['No such egg: a.log']], ['megabytes' => 0], ['megabytes' => 'x'], ['share_days' => 366], ['own_rules' => '{'], ['own_rules' => '[{"id":"a"}]'], ['own_rules' => json_encode([['id' => 'slow', 'level' => 'hint', 'match' => '(a|aa)+$', 'title' => 'x', 'do' => 'y', 'test' => ['aaa']]])], ['mclogs' => 'maybe']] as $bad) {
        $is('not saved: '.json_encode($bad), 422, $save($bad));
    }
    $code = $save(['places' => ['*: data/*/*.txt']]);
    $is('saved', [200, ['*: data/*/*.txt']], [$code, array_values((array) Extensions::settings('logs')->get('places'))]);
    $settings->setMany(['megabytes' => 1]);
    $write('/logs/big.log', str_repeat("a line of a file that is too large\n", 40_000));
    $is('too big', 422, $ask($reader, 'GET', '/read', ['path' => 'logs/big.log']));
    require __DIR__.'/sent.php';
} finally {
    $settings->setMany($before->reject(fn ($value) => $value === null)->all());
    foreach ($before->filter(fn ($value) => $value === null)->keys() as $key) {
        $settings->forget($key);
    }
    app(DeletesServers::class)->withForce()->delete($server);
    User::query()->where('username', 'like', "$run-%")->delete();
}
$is('nothing is left of its links', 0, Share::query()->where('server_id', $server->id)->count());
$is('its key at mclo.gs outlives it', ['atlast', 'server'], [Sent::query()->where('server_id', $server->id)->first()?->address['id'], Sent::query()->where('server_id', $server->id)->value('reason')]);
Sent::query()->where('server_id', $server->id)->delete();
echo $wrong ? "$wrong of $asked wrong\n" : "panel: $asked checks, all good\n";
exit($wrong ? 1 : 0);
