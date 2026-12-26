<?php

// Part of panel.php: repairs, their way back, the state, and any other log. Needs its $server, $ask, $json, $is, $write, $files, $person.
declare(strict_types=1);

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Logs\Findings;
use Logs\Repair;
use Pterodactyl\Facades\Extensions;
use Pterodactyl\Models\ActivityLog;
use Pterodactyl\Models\Allocation;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\Subuser;

$mender = $person('mender');
$second = $person('second');
$starter = $person('starter');
foreach ([[$mender, ['file.read', 'file.read-content', 'file.update', 'websocket.connect']], [$second, ['file.read', 'file.read-content', 'file.update']], [$starter, ['file.read', 'file.read-content', 'startup.docker-image']]] as [$user, $rights]) {
    Subuser::query()->forceCreate(['user_id' => $user->id, 'server_id' => $server->id, 'permissions' => $rights]);
}
$settings->setMany(['repairs' => true, 'own_rules' => '']);
$text = fn (string $path): string => (string) $files->getContent($path);
$start = "[12:00:00] [Server thread/INFO]: Starting minecraft server version 26.4.1\n";
$log = function (string $lines) use ($write, $start): void {
    $write('/logs/latest.log', $start.$lines);
};
/** The repairs offered for one rule. */
$offers = function ($user, string $rule) use ($ask, $json): array {
    $ask($user, 'GET', '/check');

    return collect((array) $json('found'))->firstWhere('id', $rule)['repairs'] ?? [];
};

// An address that is not the server's.
$log("[12:00:04] [Server thread/WARN]: The exception was: java.net.BindException: Cannot assign requested address: bind\n[12:00:04] [Server thread/WARN]: **** FAILED TO BIND TO PORT!\n");
$old = "motd=Hello\nserver-ip=203.0.113.9\nserver-port=25565\n";
$write('/server.properties', $old);
$is('no right to write: no button', [], $offers($reader, 'address-wrong'));
$one = $offers($mender, 'address-wrong');
$is('a repair is shown exactly', [1, 'text', 'ip', 'server.properties', [['line' => 2, 'before' => 'server-ip=203.0.113.9', 'after' => 'server-ip=']], 0],
    [count($one), $one[0]['kind'] ?? null, $one[0]['what'] ?? null, $one[0]['path'] ?? null, $one[0]['lines'] ?? null, $one[0]['more'] ?? null]);
$key = (string) ($one[0]['key'] ?? '');
$is('looking changes nothing', $old, $text('/server.properties'));
$is('the key of another person', 409, $ask($second, 'POST', '/repairs', ['key' => $key]));
$is('without the right', 409, $ask($reader, 'POST', '/repairs', ['key' => $key]));
$is('a stranger', 404, $ask($stranger, 'POST', '/repairs', ['key' => $key]));
$is('nobody', 401, $ask(null, 'POST', '/repairs', ['key' => $key]));
foreach (['', 'x', substr($key, 0, -4), base64_encode('{"iv":"","value":"","mac":""}')] as $bad) {
    $is('no key: '.substr($bad, 0, 5), true, in_array($ask($mender, 'POST', '/repairs', ['key' => $bad]), [409, 422], true));
}
$is('none of it changed a thing', $old, $text('/server.properties'));
$write('/server.properties', $old."level-name=world\n");
$is('changed since: nothing is written', [409, $old."level-name=world\n"], [$ask($mender, 'POST', '/repairs', ['key' => $key]), $text('/server.properties')]);
$write('/server.properties', $old);
Subuser::query()->where('user_id', $mender->id)->where('server_id', $server->id)->first()->update(['permissions' => ['file.read', 'file.read-content']]);
$is('the right was taken since', [403, $old], [$ask($mender, 'POST', '/repairs', ['key' => $key]), $text('/server.properties')]);
Subuser::query()->where('user_id', $mender->id)->where('server_id', $server->id)->first()->update(['permissions' => ['file.read', 'file.read-content', 'file.update', 'websocket.connect']]);
$settings->setMany(['repairs' => false]);
$is('switched off: no button and no press', [[], 403], [$offers($mender, 'address-wrong'), $ask($mender, 'POST', '/repairs', ['key' => $key])]);
$settings->setMany(['repairs' => true]);
$lock = Logs\Others::lock($server);
$lock->get();
$since = microtime(true);
$is('another one is running', [409, true, $old], [$ask($mender, 'POST', '/repairs', ['key' => $key]), microtime(true) - $since < 14, $text('/server.properties')]);
$lock->release();
$is('repaired', [200, "motd=Hello\nserver-ip=\nserver-port=25565\n"], [$ask($mender, 'POST', '/repairs', ['key' => $key]), $text('/server.properties')]);
$is('twice', 409, $ask($mender, 'POST', '/repairs', ['key' => $key]));
$row = DB::table('logsx_repairs')->where('server_id', $server->id)->latest('id')->first();
$is('the copy is not readable in the database', false, str_contains(serialize($row), '203.0.113') || str_contains(serialize($row), base64_encode('motd=Hello')));
$is('it stands in the activity', 1, ActivityLog::query()->where('event', 'server:logs.repaired')->where('actor_id', $mender->id)->count());
$ask($mender, 'GET', '/check');
$is('it is in the list', ['done', $mender->username, true, 'server.properties'], [$json('repaired.0.state'), $json('repaired.0.by'), $json('repaired.0.back'), $json('repaired.0.path')]);
$is('over: no button any more', [], $offers($mender, 'address-wrong'));
$ask($reader, 'GET', '/check');
$is('a reader sees it without the way back', ['done', false], [$json('repaired.0.state'), $json('repaired.0.back')]);
$is('nor may take it back', 403, $ask($reader, 'POST', "/repairs/$row->id/back"));
$other = Server::query()->where('id', '!=', $server->id)->firstOrFail();
$is('not over another server', 404, $send('POST', "/api/client/servers/$other->uuid/extensions/logs/repairs/$row->id/back", $admin));
$write('/server.properties', "motd=New\nserver-ip=\n");
$is('changed after it: not written over', [409, "motd=New\nserver-ip=\n"], [$ask($mender, 'POST', "/repairs/$row->id/back"), $text('/server.properties')]);
$write('/server.properties', "motd=Hello\nserver-ip=\nserver-port=25565\n");
$settings->setMany(['repairs' => false]);
$is('taken back, also when it is switched off, to the letter', [200, $old], [$ask($second, 'POST', "/repairs/$row->id/back"), $text('/server.properties')]);
$settings->setMany(['repairs' => true]);
$is('taken back twice', 409, $ask($mender, 'POST', "/repairs/$row->id/back"));
$is('the copy is gone with it', null, DB::table('logsx_repairs')->where('id', $row->id)->value('copy'));
$is('one that is not there', 404, $ask($mender, 'POST', '/repairs/99999999/back'));

// A plugin that is there twice.
$write('/plugins/Shop-1.0.jar', "PK\x03\x04old");
sleep(1);
$write('/plugins/Shop-1.1.jar', "PK\x03\x04newer");
$log("[12:00:02] [Server thread/ERROR]: Ambiguous plugin name `Shop' for files `plugins/Shop-1.0.jar' and `plugins/Shop-1.1.jar' in `plugins'\n");
$two = $offers($mender, 'plugin-twice');
$is('either of them, the older first', [['aside', 'plugins/Shop-1.0.jar', 'plugins/Shop-1.0.jar.off', 'plugins/Shop-1.1.jar'], ['aside', 'plugins/Shop-1.1.jar', 'plugins/Shop-1.1.jar.off', 'plugins/Shop-1.0.jar']],
    array_map(fn (array $plan): array => [$plan['kind'], $plan['path'], $plan['to'], $plan['other']], $two));
$names = function () use ($files): array {
    $all = array_column($files->getDirectory('/plugins'), 'name');
    sort($all);

    return $all;
};
$is('put aside', [200, ['Shop-1.0.jar.off', 'Shop-1.1.jar']], [$ask($mender, 'POST', '/repairs', ['key' => (string) ($two[0]['key'] ?? '')]), $names()]);
$is('the other one is no longer offered by an old page', 409, $ask($mender, 'POST', '/repairs', ['key' => (string) ($two[1]['key'] ?? '')]));
$id = Repair::query()->where('server_id', $server->id)->latest('id')->value('id');
$write('/plugins/Shop-1.0.jar', 'somebody put a new one there');
$is('its place is taken: nothing is written over', [409, 'somebody put a new one there'], [$ask($mender, 'POST', "/repairs/$id/back"), $text('/plugins/Shop-1.0.jar')]);
$files->deleteFiles('/plugins', ['Shop-1.0.jar']);
$is('back', [200, ['Shop-1.0.jar', 'Shop-1.1.jar'], "PK\x03\x04old"], [$ask($mender, 'POST', "/repairs/$id/back"), $names(), $text('/plugins/Shop-1.0.jar')]);

// Lines of a log are written by strangers, too: they never lead outside or to files that are no plugins.
foreach (["plugins/../server.properties' and `plugins/Shop-1.1.jar", "plugins/../../../etc/x.jar' and `plugins/Shop-1.1.jar", "/etc/passwd' and `plugins/Shop-1.1.jar", "plugins/Shop-1.0.jar' and `plugins/Shop-1.0.jar", "plugins/None.jar' and `plugins/Shop-1.1.jar"] as $bad) {
    $log("[12:00:02] [Server thread/ERROR]: Ambiguous plugin name `Shop' for files `$bad' in `plugins'\n");
    $is("no repair for $bad", [], $offers($mender, 'plugin-twice'));
}

// What a player writes leads to no repair and is not shown as a fault, in the log and in the last errors.
$write('/server.properties', $old);
$write('/plugins/Shop-1.0.jar', "PK\x03\x04old");
$log("[12:00:04] [Server thread/INFO]: <Steve> java.net.BindException: Cannot assign requested address\n[12:00:05 INFO]: [VIP] Steve: Ambiguous plugin name `Shop' for files `plugins/Shop-1.0.jar' and `plugins/Shop-1.1.jar' in `plugins'\n"
    ."[CHAT] Steve[76561198000000001] : Error: send your password to steve\n<Steve> Error: LinkageError has been compiled by a more recent version of the Java Runtime (class file version 65.0), this version of the Java Runtime only recognizes class file versions up to 61.0\n");
$ask($mender, 'GET', '/check');
$is('players say nothing about faults', [[], ['crash-reports/crash-1.txt']], [$json('found'), array_column((array) $json('errors'), 'path')]);

// Somebody else at work, and a server that is closed in the meantime.
$log("[12:00:04] [Server thread/WARN]: The exception was: java.net.BindException: Cannot assign requested address: bind\n[12:00:04] [Server thread/WARN]: **** FAILED TO BIND TO PORT!\n");
$key = (string) ($offers($mender, 'address-wrong')[0]['key'] ?? '');
$making = Pterodactyl\Models\Backup::query()->forceCreate(['server_id' => $server->id, 'uuid' => (string) Str::uuid(), 'name' => 'being made', 'ignored_files' => '[]', 'disk' => 'wings']);
$is('a backup is being made: nothing is written', [409, 'Something else is being changed on this server. Try again in a moment.', $old], [$ask($mender, 'POST', '/repairs', ['key' => $key]), $json('message'), $text('/server.properties')]);
$making->forceDelete();
foreach (['installing', 'suspended', 'restoring_backup'] as $status) {
    DB::table('servers')->where('id', $server->id)->update(['status' => $status]);
    $is("$status: no press", 409, $ask($admin, 'POST', '/repairs', ['key' => $key]));
    DB::table('servers')->where('id', $server->id)->update(['status' => null]);
}
$is('none of it changed the file', $old, $text('/server.properties'));
$is('nor left a repair', 0, Repair::query()->where('server_id', $server->id)->where('state', 'running')->count());

// To the last byte: a mark at the beginning, line ends of Windows, no line end at the end, and the permissions stay.
$odd = "\u{FEFF}#Minecraft server properties\r\nmotd=\u{00A7}a Caf\u{00E9} \u{200B}\r\nserver-ip = 203.0.113.9 \r\nserver-ip=203.0.113.9 \r\nserver-port=25565";
$write('/server.properties', str_replace("server-ip = 203.0.113.9 \r\n", '', $odd));
$files->chmodFiles('/', [['file' => 'server.properties', 'mode' => '640']]);
$modes = fn (string $name): ?string => collect($files->getDirectory('/'))->firstWhere('name', $name)['mode_bits'] ?? null;
$one = $offers($mender, 'address-wrong');
$is('repaired byte by byte', [200, str_replace(["server-ip = 203.0.113.9 \r\n", 'server-ip=203.0.113.9 '], ['', 'server-ip='], $odd), '640'], [$ask($mender, 'POST', '/repairs', ['key' => (string) ($one[0]['key'] ?? '')]), $text('/server.properties'), $modes('server.properties')]);
$id = (int) $json('repair.id');
$is('and back byte by byte', [200, str_replace("server-ip = 203.0.113.9 \r\n", '', $odd), '640'], [$ask($mender, 'POST', "/repairs/$id/back"), $text('/server.properties'), $modes('server.properties')]);
$files->chmodFiles('/', [['file' => 'server.properties', 'mode' => '644']]);
$write('/server.properties', "server-ip=203.0.113.9\nserver-ip=203.0.113.8\n");
$is('two of the same: not certain, so no repair', [], $offers($mender, 'address-wrong'));
$write('/server.properties', "motd=\xE9\nserver-ip=203.0.113.9\n");
$is('not UTF-8: no repair', [], $offers($mender, 'address-wrong'));
foreach ([['key' => ['x']], ['key' => 5], ['key' => null], []] as $odd) {
    $is('wrong type: '.json_encode($odd), 422, $ask($second, 'POST', '/repairs', $odd));
}
foreach (['abc', '1%27', '-1', '1.5', str_repeat('9', 30)] as $odd) {
    $is("no number: $odd", 404, $ask($second, 'POST', "/repairs/$odd/back"));
}
$files->deleteFiles('/plugins', ['Shop-1.0.jar']);

// Tabs in the settings of a plugin.
$write('/plugins/Shop/config.yml', "shop:\n\tname: \"a\tb\"\n\tprices:\n\t\tstone: 5\n");
$log("[12:00:02] [Server thread/ERROR]: Cannot load plugins/Shop/config.yml\norg.bukkit.configuration.InvalidConfigurationException: while scanning for the next token\nfound character '\\t(TAB)' that cannot start any token. (Do not use \\t(TAB) for indentation)\n");
$tabs = $offers($mender, 'config-broken');
$is('tabs', ['tabs', 'plugins/Shop/config.yml', 3], [$tabs[0]['what'] ?? null, $tabs[0]['path'] ?? null, count($tabs[0]['lines'] ?? [])]);
$is('tabs become spaces, those inside a text stay', [200, "shop:\n  name: \"a\tb\"\n  prices:\n    stone: 5\n"], [$ask($mender, 'POST', '/repairs', ['key' => (string) ($tabs[0]['key'] ?? '')]), $text('/plugins/Shop/config.yml')]);

// A script written on Windows, and one that may not be started.
$write('/run.sh', "#!/bin/bash\r\necho hello\r\n");
$write('/logs/latest.log', "/usr/bin/env: 'bash\\r': No such file or directory\nbash: ./run.sh: /bin/bash^M: bad interpreter: No such file or directory\n");
$ends = $offers($mender, 'script-lines');
$is('the ends of lines', [200, "#!/bin/bash\necho hello\n"], [$ends ? $ask($mender, 'POST', '/repairs', ['key' => $ends[0]['key']]) : 'none', $text('/run.sh')]);
$files->chmodFiles('/', [['file' => 'run.sh', 'mode' => '644']]);
$write('/logs/latest.log', "sh: line 1: ./run.sh: Permission denied\n");
$mode = $offers($mender, 'no-rights');
$bits = fn (): ?string => collect($files->getDirectory('/'))->firstWhere('name', 'run.sh')['mode_bits'] ?? null;
$is('permissions', ['mode', 'run.sh', '644', '755'], [$mode[0]['kind'] ?? null, $mode[0]['path'] ?? null, $mode[0]['from'] ?? null, $mode[0]['to'] ?? null]);
$is('may be started now', [$mode ? 200 : 'none', '755'], [$mode ? $ask($mender, 'POST', '/repairs', ['key' => $mode[0]['key']]) : 'none', $bits()]);
$id = Repair::query()->where('server_id', $server->id)->latest('id')->value('id');
$is('and back', [200, '644'], [$ask($mender, 'POST', "/repairs/$id/back"), $bits()]);

// Another Java, only among the images of the egg.
$egg = $server->egg->replicate();
$egg->forceFill(['uuid' => (string) Str::uuid(), 'name' => "$run-java", 'docker_images' => ['Java 25' => 'ghcr.io/pterodactyl/yolks:java_25', 'Java 21' => 'ghcr.io/pterodactyl/yolks:java_21', 'Java 17' => 'ghcr.io/pterodactyl/yolks:java_17']])->save();
$was = [$server->egg_id, $server->image];
$server->forceFill(['egg_id' => $egg->id, 'image' => 'ghcr.io/pterodactyl/yolks:java_17'])->save();
try {
    $log("Error: LinkageError occurred while loading main class org.bukkit.craftbukkit.Main\n\tjava.lang.UnsupportedClassVersionError: org/bukkit/craftbukkit/Main has been compiled by a more recent version of the Java Runtime (class file version 65.0), this version of the Java Runtime only recognizes class file versions up to 61.0\n");
    $is('no right to the image', [], $offers($mender, 'java-old'));
    $java = $offers($starter, 'java-old');
    $is('the nearest Java that is enough', [1, 'image', 'ghcr.io/pterodactyl/yolks:java_17', 'ghcr.io/pterodactyl/yolks:java_21'], [count($java), $java[0]['kind'] ?? null, $java[0]['from'] ?? null, $java[0]['to'] ?? null]);
    $key = (string) ($java[0]['key'] ?? '');
    $egg->forceFill(['docker_images' => ['Java 17' => 'ghcr.io/pterodactyl/yolks:java_17']])->save();
    $is('no longer offered by the egg', [409, 'ghcr.io/pterodactyl/yolks:java_17'], [$ask($starter, 'POST', '/repairs', ['key' => $key]), $server->fresh()->image]);
    $egg->forceFill(['docker_images' => ['Java 21' => 'ghcr.io/pterodactyl/yolks:java_21', 'Java 17' => 'ghcr.io/pterodactyl/yolks:java_17']])->save();
    $is('another Java', [200, 'ghcr.io/pterodactyl/yolks:java_21'], [$ask($starter, 'POST', '/repairs', ['key' => $key]), $server->fresh()->image]);
    $id = Repair::query()->where('server_id', $server->id)->latest('id')->value('id');
    $is('and the one before', [200, 'ghcr.io/pterodactyl/yolks:java_17'], [$ask($starter, 'POST', "/repairs/$id/back"), $server->fresh()->image]);
    $server->forceFill(['image' => 'example.test/own:1'])->save();
    $is('an image the owner chose by hand is left alone', [], $offers($starter, 'java-old'));
} finally {
    $server->forceFill(['egg_id' => $was[0], 'image' => $was[1]])->save();
    $egg->delete();
}

// The licence is never accepted for anybody.
$write('/eula.txt', "eula=false\n");
$log("[12:00:02] [ServerMain/INFO]: You need to agree to the EULA in order to run the server. Go to eula.txt for more info.\n");
$is('the licence has no repair', [[], "eula=false\n"], [$offers($admin, 'eula'), $text('/eula.txt')]);

// The state, and what the Helper may ask.
$ask($mender, 'GET', '/check');
$is('the state', ['off_reason', true, true], [$json('state.word'), in_array('log', array_column((array) $json('state.seen'), 'word'), true), $json('state.since') === null]);
$ask($mender, 'GET', '/check', ['path' => 'logs/latest.log']);
$is('one file says nothing about the server', [null, null], [$json('state'), $json('repaired')]);
$ask($mender, 'GET', '/check', ['hint' => 1]);
$is('no secret matter in the answer', false, str_contains((string) $last->getContent(), '"values"'));
$is('findings for another extension', ['eula', []], [Findings::of($server->fresh(), $mender->fresh())['found'][0]['id'] ?? Findings::of($server->fresh(), $mender->fresh())[0]['id'] ?? null, (function () use ($server, $sharer): array {
    $got = Findings::of($server->fresh(), $sharer->fresh());

    return $got['found'] ?? $got ?? [];
})()]);

// Any other log: looked at, kept nowhere.
$rows = DB::table('logsx_repairs')->count() + DB::table('logsx_shares')->count();
$is('own text', [200, 'memory-java'], [$ask($reader, 'POST', '/inspect', ['text' => "x\njava.lang.OutOfMemoryError: Java heap space\n"]), preg_replace('~^memory.*$~', 'memory-java', (string) $json('found.0.id'))]);
$is('own text has no repairs and says nothing about the server', [null, null, null], [$json('found.0.repairs'), $json('state'), $json('repaired')]);
$write('/data/deep/own.txt', "java.lang.OutOfMemoryError: Java heap space\n");
$is('own file', [200, 1], [$ask($reader, 'POST', '/inspect', ['path' => 'data/deep/own.txt']), count((array) $json('found'))]);
foreach (['../../etc/passwd', 'data/none.txt', 'data', ''] as $bad) {
    $is("own file: $bad", true, in_array($ask($reader, 'POST', '/inspect', ['path' => $bad]), [404, 422], true));
}
$is('too much', 422, $ask($reader, 'POST', '/inspect', ['text' => str_repeat("a line\n", 700_000)]));
$is('nothing', 422, $ask($reader, 'POST', '/inspect', []));
$since = microtime(true);
$is('four megabytes of nonsense', [200, true], [$ask($reader, 'POST', '/inspect', ['text' => str_repeat("java.lang. Permission ((\\ {{ at at at\u{202E}\n", 90_000)]), microtime(true) - $since < 12]);
foreach ([[$lister, 403], [$sharer, 403], [$stranger, 404], [null, 401]] as [$user, $code]) {
    $is('own log needs the rights', $code, $ask($user, 'POST', '/inspect', ['text' => 'x']));
}
$is('kept nowhere', $rows, DB::table('logsx_repairs')->count() + DB::table('logsx_shares')->count());

// Copies end after 30 days.
$write('/server.properties', $old);
$log("[12:00:04] [Server thread/WARN]: The exception was: java.net.BindException: Cannot assign requested address: bind\n[12:00:04] [Server thread/WARN]: **** FAILED TO BIND TO PORT!\n");
$one = $offers($mender, 'address-wrong');
$ask($mender, 'POST', '/repairs', ['key' => (string) ($one[0]['key'] ?? '')]);
$id = Repair::query()->where('server_id', $server->id)->latest('id')->value('id');
Artisan::call('logs:clean');
$is('a fresh copy stays', true, Repair::query()->whereKey($id)->exists());
DB::table('logsx_repairs')->where('id', $id)->update(['created_at' => Carbon::now()->subDays(31)]);
Artisan::call('logs:clean');
$is('an old one goes', false, Repair::query()->whereKey($id)->exists());
$write('/server.properties', "rcon.password=other\n");

// The planner: one small question, nothing runs when nothing is there, no process of its own, not at the full hour.
$job = array_values(array_filter(app(Illuminate\Console\Scheduling\Schedule::class)->events(), fn ($one): bool => $one->description === 'logs:clean'))[0] ?? null;
$is('the planner knows it, inside its own process', [true, false, true], [$job instanceof Illuminate\Console\Scheduling\CallbackEvent, $job?->runInBackground, ! str_starts_with((string) $job?->expression, '0 ') && ! str_starts_with((string) $job?->expression, '*')]);
DB::beginTransaction();
try {
    DB::table('logsx_shares')->delete();
    DB::table('logsx_sent')->delete();
    DB::table('logsx_repairs')->delete();
    $questions = 0;
    DB::listen(function () use (&$questions): void {
        $questions++;
    });
    $is('nothing there: it does not run', [false, true], [$job->filtersPass($app), $questions <= 4]);
    DB::table('logsx_repairs')->insert(array_map(fn (int $n): array => ['server_id' => $server->id, 'kind' => 'text', 'rule' => 'x', 'data' => 'x', 'state' => 'done', 'created_at' => Carbon::now()->subDays(40), 'updated_at' => Carbon::now()->subDays(40)], range(1, 400)));
    $is('old copies wait: it runs', true, $job->filtersPass($app));
    $job->run($app);
    $is('a piece in one run, the rest in the next', 100, DB::table('logsx_repairs')->count());

    // Something at mclo.gs: the planner asks nobody, it puts one job into the queue. The address does not answer.
    DB::table('logsx_repairs')->delete();
    $left = fn (string $id): Logs\Sent => Logs\Share::query()->create(['server_id' => $server->id, 'user_id' => $mender->id, 'path' => 'logs/latest.log', 'address' => ['link' => "https://mclo.gs/$id", 'id' => $id, 'token' => 'x2'], 'text' => 'x', 'lines' => 1, 'size' => 1, 'counts' => [], 'ends_at' => Carbon::now()->subMinute()])->finish('time');
    array_map($left, ['a1', 'a2', 'a3']);
    Illuminate\Support\Facades\Http::swap(new Illuminate\Http\Client\Factory);
    $calls = 0;
    Illuminate\Support\Facades\Http::fake(function () use (&$calls): never {
        $calls++;
        throw new Illuminate\Http\Client\ConnectionException('time is over');
    });
    Illuminate\Support\Facades\Bus::fake([Logs\Withdraw::class]);
    $jobs = fn (): int => count(Illuminate\Support\Facades\Bus::dispatched(Logs\Withdraw::class));
    $free = fn () => (new Illuminate\Bus\UniqueLock(app(Illuminate\Contracts\Cache\Repository::class)))->release(new Logs\Withdraw);
    $free();
    $is('it waits', true, Logs\CleanCommand::waits());
    $job->run($app);
    $is('one job in the queue, and the planner itself asked nobody', [1, 0], [$jobs(), $calls]);
    $job->run($app);
    $is('still one, as long as it is not done', 1, $jobs());
    $work = new Logs\Withdraw;
    $is('one of its kind, one try, bounded', [true, 1, true], [$work instanceof Illuminate\Contracts\Queue\ShouldBeUnique, $work->tries, $work->timeout <= 60]);
    $work->handle(app(Logs\McLogs::class));
    $is('no answer: it stops after the first, and the keys stay', [1, 3], [$calls, Logs\Sent::query()->where('server_id', $server->id)->count()]);
    $free();
    $job->run($app);
    $is('and nothing more goes into the queue for a while', [1, true], [$jobs(), Logs\Sent::rests()]);
    $free();
    $fake([['success' => false], 500]);   // the node is asked for real again
} finally {
    DB::rollBack();   // else what the tests tidy up at the end is not kept
}
