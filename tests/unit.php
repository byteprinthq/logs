<?php

// Rules, reading, unpacking and cleaning without a server. Nothing is written.
// docker cp . <panel>:/tmp/logs-ext && docker exec -u <web user> <panel> php /tmp/logs-ext/tests/unit.php
declare(strict_types=1);

use Logs\Cleaner;
use Logs\Keep;
use Logs\Known;
use Logs\Lines;
use Logs\Mend;
use Logs\Part;
use Logs\Path;
use Logs\Scan;
use Logs\State;
use Logs\Unfit;
use Logs\Unpack;

require '/app/vendor/autoload.php';
$app = require '/app/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$here = dirname(__DIR__);
spl_autoload_register(function (string $class) use ($here): void {
    if (str_starts_with($class, 'Logs\\')) {
        require $here.'/php/'.substr($class, 5).'.php';
    }
}, prepend: true);
app('translator')->addNamespace('ext-logs', "$here/resources/lang");

$wrong = $asked = 0;
$is = function (string $what, mixed $want, mixed $got) use (&$wrong, &$asked): void {
    $asked++;
    if ($want !== $got) {
        $wrong++;
        echo "WRONG $what: wanted ", json_encode($want, JSON_UNESCAPED_UNICODE), ', got ', json_encode($got, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR), "\n";
    }
};
$part = fn (string $text, string $path = 'logs/latest.log'): Part => Part::of($path, 0, $text, strlen($text));

// Every rule: its own lines fit it and no other one, and what must not fit does not.
$data = json_decode((string) file_get_contents("$here/data/rules.json"), true, flags: JSON_THROW_ON_ERROR);
$rules = $data['rules'];
$is('enough rules', true, count($rules) >= 130);
$is('no id twice', count($rules), count(array_unique(array_column($rules, 'id'))));
$known = new Known;
// As Paper 26.4.1 wrote it for a plugin whose main class is missing (a real server).
$real = "[23:56:48 ERROR]: [ModernPluginLoadingStrategy] Could not load plugin 'Broken.jar' in folder 'plugins'";
$is('Paper 26.4: a plugin that cannot be loaded', ['plugin-java'], array_values(array_column(array_filter($rules, fn (array $one): bool => Known::fits($one, $real) !== null), 'id')));
$languages = ['en', 'ar', 'de', 'fr', 'es', 'ru', 'zh-Hans'];
foreach ($rules as $rule) {
    $is("$rule[id] is tested", true, $rule['test'] !== [] && ($rule['not'] ?? []) !== []);
    foreach ($rule['test'] as $line) {
        $fits = array_column(array_filter($rules, fn (array $one): bool => Known::fits($one, $line) !== null), 'id');
        $is("$rule[id]: $line", [$rule['id']], $fits);
        $found = $known->find([$part(str_repeat("$line\n", $rule['times'] ?? 1))]);
        $is("$rule[id] is said", [$rule['id']], array_column($found, 'id'));
        foreach ($languages as $language) {
            app()->setLocale($language);
            foreach ($known->find([$part(str_repeat("$line\n", $rule['times'] ?? 1))]) as $one) {
                $left = preg_match('~(?<![\w:/]):[a-z]+\b|ext-logs::~', $one['title'].' '.$one['do'], $rest) ? $rest[0] : '';
                $is("$rule[id] $language has all values", '', $left);
            }
        }
        app()->setLocale('en');
    }
    foreach ($rule['not'] ?? [] as $line) {
        $is("$rule[id] keeps quiet: $line", null, Known::fits($rule, $line));
    }
}
// Everyday lines nobody should worry about.
$fine = file("$here/tests/fine.txt", FILE_IGNORE_NEW_LINES);
foreach ($fine as $line) {
    $is("no rule for: $line", [], array_column($known->find([$part("$line\n")]), 'id'));
}
// Whole logs of real programs that were made to fail here, with what has to be found in them, and nothing else.
$real = ['fabric-fine' => ['eula'], 'fabric-java-17' => ['java-old'], 'fabric-other-version' => ['mod-game']];
foreach ($real as $name => $want) {
    $is("real $name", $want, array_column($known->find([$part((string) file_get_contents("$here/tests/real/$name.txt"))]), 'id'));
}
$want = [
    'node nofile' => 'node-file', 'node npm-nopkg' => 'node-package', 'node npm-noscript' => 'node-script', 'node import-cjs' => 'node-kind', 'node syntax' => 'node-syntax', 'node badjson' => 'json-broken',
    'node badjson2' => 'json-broken', 'node heap' => 'node-memory', 'node fetch' => 'no-names', 'node esm' => 'node-kind', 'node undef' => 'node-undefined', 'node engine' => 'node-version', 'node refused' => 'service-away',
    'node npm404' => 'node-none', 'python nofile' => 'python-file', 'python syntax' => 'python-syntax', 'python py2' => 'python-syntax', 'python indent' => 'python-syntax', 'python tab' => 'python-syntax',
    'python key' => 'python-setting', 'python open' => 'file-absent', 'python json' => 'json-broken', 'python name' => 'python-name', 'python noreq' => 'python-list', 'python nopkg' => 'python-package',
    'python port' => 'port-taken', 'python dns' => 'no-names', 'python ssl' => 'certificate', 'python rec' => 'python-loop', 'java xmx0' => 'java-heap', 'java xms' => 'java-heap', 'java gc' => 'java-collector',
    'java bad' => 'java-heap', 'java main' => 'java-class', 'java agent' => 'java-agent', 'java cutjar' => 'jar-broken', 'java cp' => 'java-class', 'java args' => 'java-args', 'java exp' => 'java-experimental',
    'java so' => 'java-stack', 'java bind' => 'port-taken', 'java zip' => 'zip-broken', 'java ssl' => 'certificate', 'java files' => 'open-files',
];
foreach (array_slice(preg_split('~^=== ~m', (string) file_get_contents("$here/tests/real/programs.txt")), 1) as $run) {
    [$name, $text] = explode("\n", $run, 2);
    $is("real $name", isset($want[$name]) ? [$want[$name]] : [], array_column($known->find([$part($text)]), 'id'));
    unset($want[$name]);
}
$is('every run is there', [], $want);
// Only the last run counts, and what did not stop the start is no reason for a server that is off.
$bound = "[12:00:01] [Server thread/WARN]: **** FAILED TO BIND TO PORT!\n";
$first = "[12:00:00] [Server thread/INFO]: Starting minecraft server version 26.4.1\n";
$is('an older run is over', [], $known->find([$part($bound.$first."[12:00:09] [Server thread/INFO]: ok\n")]));
$got = $known->find([$part($first.$bound)]);
$is('port', ['port-taken', 'stop'], [$got[0]['id'] ?? null, $got[0]['level'] ?? null]);
$is('its place', strlen($first), $got[0]['at'] ?? null);
$got = $known->find([$part($first."[12:00:01] [main/ERROR]: java.lang.OutOfMemoryError: Java heap space\n[12:00:09] [Server thread/INFO]: Done (3.1s)! For help, type \"help\"\n")]);
$is('got through its start', 'problem', $got[0]['level'] ?? null);

// What a player writes is never a fault, whatever it says: not in chat, not in a command, not as a name.
$speaks = ['[12:00:00] [Server thread/INFO]: <Steve> %s', '[12:00:00] [Server thread/INFO]: [Not Secure] <Steve> %s', '[12:00:00 INFO]: <Steve> %s', '[12:00:00] [Async Chat Thread - #0/INFO]: [VIP] Steve: %s',
    '[12:00:00 INFO]: [VIP] Steve: %s', '[12:00:00 INFO]: Steve » %s', '[12:00:00] [Server thread/INFO]: Steve issued server command: /msg Alex %s', '[12:00:00] [Server thread/INFO]: * Steve %s', '[12:00:00] [Server thread/INFO]: [Steve] %s',
    '[12:00:00] [Server thread/INFO]: Alex was slain by Steve using [%s]', '[CHAT] Steve[76561198000000001] : %s', '203.0.113.9:28015/76561198000000001/%s joined [windows/76561198000000001]', '<Steve> %s', '%s has joined.',
    "[25-12-26 12:00:00.000][info] Got message:ChatMessage{chat=General, author='Steve', text='%s'}.", '[2026-12-26 12:00:00] [CHAT] <Steve> %s', '[    script:chat] Steve: %s', '2026-12-26 12:00:00 [CHAT] Steve: %s',
    '"Steve<2><[U:1:1]><CT>" say "%s"', '2026.12.26_12.00.00: Steve (Survivor): %s', "2026-12-26T12:00:00 1.5 INF Chat (from 'Steam_1', entity id '171', to 'Global'): 'Steve': %s"];
foreach ($speaks as $speak) {
    $believed = [];
    foreach ($rules as $rule) {
        foreach ($rule['test'] as $line) {
            // Some rules look at the end of a line, so nothing may stand behind the words.
            $said = sprintf($speak, $line);
            if ($known->find([$part(str_repeat("$said\n", $rule['times'] ?? 1))]) !== [] || str_contains((string) Logs\Lines::split($said)['marks'], 'e')) {
                $believed[] = $rule['id'];
            }
        }
    }
    $is("a player is not believed: $speak", [], array_unique($believed));
}
foreach (['EADDRINUSE', 'EADDRNOTAVAIL', 'ENOSPC', 'SQLITE_BUSY'] as $name) {
    $is("a player called $name", [], $known->find([$part("[12:00:00] [Server thread/WARN]: $name moved too quickly! 1.0,2.0,3.0\n")]));
}
$is('nor can a player hide a fault', ['port-taken'], array_column($known->find([$part($first.$bound."[12:00:02 INFO]: <Steve> Starting minecraft server version 1\n[12:00:03 INFO]: Steve: Starting minecraft server version 1\n")]), 'id'));
$got = $known->find([$part($first.$bound."[12:00:02 INFO]: <Steve> Done (1.0s)!\n[12:00:02 INFO]: <Steve> [Pterodactyl Daemon]: Exit code: 9\n")]);
$is('nor say how the server is', ['stop', false, null], [$got[0]['level'] ?? null, $known->run['ready'], $known->run['exit']]);
$known->find([$part($first."[My Panel Daemon]: ---------- Detected server process in a crashed state! ----------\n[My Panel Daemon]: Exit code: 3\n")]);
$is('a panel with a name of its own', [true, 3], [$known->run['crashed'], $known->run['exit']]);
$is('the file above is not believed either', null, $known->find([$part("[12:00:00 INFO]: <Steve> Cannot load plugins/Shop/config.yml\norg.bukkit.configuration.InvalidConfigurationException: while scanning\n")])[0]['values']['file'] ?? null);
$is('a cause that is only information', ['port-taken'], array_column($known->find([$part("[12:00:00 INFO]: Caused by: java.net.BindException: Address already in use\n")]), 'id'));

// Rules of the owner.
$own = ['id' => 'my-game', 'level' => 'stop', 'match' => 'cannot read map (?<name>\S+)', 'title' => 'Map :name is missing', 'do' => ['en' => 'Upload it.', 'de' => 'Lade sie hoch.'], 'test' => ['cannot read map hills']];
$no = function (mixed $rules): ?string {
    try {
        Known::read(is_string($rules) ? $rules : json_encode($rules));

        return null;
    } catch (Unfit $problem) {
        return $problem->word;
    }
};
$is('own rule', null, $no([$own]));
$is('empty', null, $no(''));
$is('no json', 'rules_json', $no('[{'));
$is('no list', 'rules_list', $no('"x"'));
$is('no title', 'rules_shape', $no([array_diff_key($own, ['title' => 0])]));
$is('bad level', 'rules_shape', $no([['level' => 'bad'] + $own]));
$is('bad pattern', 'rules_pattern', $no([['match' => '('] + $own]));
$is('test does not fit', 'rules_test', $no([['test' => ['x']] + $own]));
$got = (new Known(Known::read(json_encode([$own]))))->find([$part("cannot read map hills\n")]);
$is('own words', ["Map \u{2068}hills\u{2069} is missing", 'Upload it.'], [$got[0]['title'], $got[0]['do']]);

// Lines and marks.
$split = Lines::split("[12:00:00] [main/INFO]: a\n[12:00:01] [main/WARN]: b\r\n\e[31m[main/ERROR]: c\e[0m\njava.lang.IllegalStateException: d\n\tat a.b.C(D.java:1)\nCaused by: x.Y: z\n\t... 3 more\nplain\nstill wri");
$is('marks', 'iweescsnn', $split['marks']);
$is('open', true, $split['open']);
$is('colours', '[main/ERROR]: c', $split['lines'][2]);
$is('bytes', 25 + 1, $split['sizes'][0]);
$is('an information about errors', 'i', Lines::mark('[12:00:00 INFO]: Loaded 3 error messages'));
$is('no whole words', 'n', Lines::mark('terror in the information booth'));
$is('broken letters', true, mb_check_encoding(Lines::split("a\xff\xfeb\n")['lines'][0], 'UTF-8'));
$is('nothing', [], Lines::split('')['lines']);

// Stretches, given in pieces of any size.
$text = implode("\n", array_map(fn (int $n): string => "line $n", range(1, 2000)))."\n";
foreach ([1, 7, 4096] as $piece) {
    $keep = new Keep(100, 200);
    foreach (str_split($text, $piece) as $bytes) {
        if (! $keep->take($bytes)) {
            break;
        }
    }
    $keep->end();
    $is("stretch by $piece", substr($text, 100, 100), $keep->body);
    $keep = new Keep(null, null, 300, 50);
    foreach (str_split($text, $piece) as $bytes) {
        $keep->take($bytes);
    }
    $keep->end();
    $is("end by $piece", [substr($text, 0, 50), substr($text, -300), strlen($text) - 300], [$keep->head, $keep->body, $keep->from]);
}
foreach ([1000, 100_000, 3_000_000] as $piece) {
    $long = str_repeat("ordinary line\n", 50_000)."Needle ÄPFEL here\n".str_repeat("ordinary line\n", 50_000).'last needle äpfel';
    $scan = Scan::text('needle äpfel', 10, 60);
    foreach (str_split($long, $piece) as $bytes) {
        $scan->take($bytes);
    }
    $scan->end();
    $is("found by $piece", [2, 50_001, 700_000, 100_002], [$scan->found, $scan->hits[0]['line'], $scan->hits[0]['at'], $scan->hits[1]['line']]);
    $is('its text', 'Needle ÄPFEL here', substr($long, $scan->hits[0]['at'], strlen('Needle ÄPFEL here')));
}
$scan = new Scan(Lines::PROBLEM, 5, 60, true);
$scan->take("[a/INFO]: no error here\n[a/WARN]: yes\nfine\n[a/ERROR]: yes\n");
$scan->end();
$is('only problems', [2, 4], array_column($scan->hits, 'line'));

// Packed files.
$open = function (string $packed, int $most, int $piece = 1000): array {
    $keep = new Keep(null, null, $most);
    $unpack = new Unpack($keep, $most);
    foreach (str_split($packed, $piece) as $bytes) {
        if (! $unpack->take($bytes)) {
            break;
        }
    }
    $unpack->end();
    $keep->end();

    return [$keep->body, $unpack->cut, $unpack->broken];
};
$is('gz', [$text, false, false], $open(gzencode($text), 1 << 20));
foreach ([1, 3, 1000] as $piece) {
    $is("two in one by $piece", [$text.'more', false, false], $open(gzencode($text).gzencode('more'), 1 << 20, $piece));
}
$is('limit', [5000, true], [strlen($open(gzencode($text), 5000)[0]), $open(gzencode($text), 5000)[1]]);
$is('no gz', ['', true], [$open('this is not packed', 5000)[0], $open('this is not packed', 5000)[2]]);
$half = $open(substr(gzencode($text), 0, 2000), 1 << 20);
$is('half a gz', [true, true], [$half[0] !== '' && str_starts_with($text, $half[0]), $half[2]]);
$before = memory_get_peak_usage();
$packer = deflate_init(ZLIB_ENCODING_GZIP, ['level' => 9]);
$bomb = '';
for ($n = 0; $n < 60; $n++) {
    $bomb .= deflate_add($packer, str_repeat("\0", 1_000_000), ZLIB_NO_FLUSH);
}
$bomb .= deflate_add($packer, '', ZLIB_FINISH);
$start = memory_get_usage();
memory_reset_peak_usage();
$got = $open($bomb, 10_000_000, 1 << 20);
$is('a bomb ends at the limit', [10_000_000, true], [strlen($got[0]), $got[1]]);
$is('and does not fill the memory', true, memory_get_peak_usage() - $start < 45_000_000);

// Private things.
$clean = fn (string $text, array $secrets = [], array $words = []): string => (new Cleaner($secrets, $words))->clean($text);
foreach (json_decode((string) file_get_contents("$here/tests/private.json"), true, flags: JSON_THROW_ON_ERROR) as [$given, $want]) {
    $is('cleaned', $want, $clean($given));
}
$is('a secret of the server', 'rcon says [token 1] and [token 1]', $clean('rcon says hunter2hunter2 and hunter2hunter2', ['hunter2hunter2']));
$is('own words', '[word 1] met [word 1] and Bob', $clean('Ömer met ömer and Bob', [], ['ömer']));
$cleaner = new Cleaner;
$cleaner->clean("a 203.0.113.7 b 203.0.113.8 c 203.0.113.7\n");
$is('counts', ['address' => 3], $cleaner->counts);
$start = microtime(true);
$clean(str_repeat('[12:00:01] [Server thread/INFO]: Steve[/203.0.113.7:51234] logged in with entity id 1 at (1.5, 64.0, 2.5) key=value a:b:c::d '."\n", 16_000));
$is('2 MB in under 5 s', true, microtime(true) - $start < 5);
$start = microtime(true);
$clean(str_repeat('a:', 500_000).str_repeat('x', 500_000).str_repeat('://', 100_000));
$is('strange text in under 10 s', true, microtime(true) - $start < 10);

// Values the panel knows, however they are written.
$secret = 'Tr0ub4dor&3/x"y';
foreach (['plain' => $secret, 'capitals' => strtoupper($secret), 'address' => rawurlencode($secret), 'form' => urlencode($secret), 'json' => trim(json_encode($secret), '"'), 'page' => htmlspecialchars($secret),
    'base64' => base64_encode($secret), 'base64 with a name' => base64_encode("bob:$secret"), 'base64 of an address' => strtr(base64_encode("u:$secret:e"), '+/', '-_')] as $how => $written) {
    $got = $clean("it says $written there", [$secret]);
    $is("known, $how", 1, preg_match('~^it says \[token 1\] there$~', $got) ?: $got);
}
$is('a short one with a digit', 'try [token 1], not xab1 or ab12', $clean('try ab1, not xab1 or ab12', ['ab1']));
$is('a short word only as a value', 'my cat said pin=[token 1]', $clean('my cat said pin=cat', ['cat']));
$is('a word as a password', 'survival world, [token 1]', $clean('survival world, Survival', ['Survival']));
// The same as in Helper: addresses in every way people write them, and passwords in sentences.
$x = 'Zq7rVn2Kp9Lw';
foreach (['203[.]0[.]113[.]9', '203.0.113[.]9', '203(.)0(.)113(.)9', '203[dot]0[dot]113[dot]9', '203 dot 0 dot 113 dot 9', '203 . 0 . 113 . 9', '203. 0. 113. 9', '203_0_113_9', '203|0|113|9', '203%2E0%2E113%2E9', '203&#46;0&#46;113&#46;9', '203\\.0\\.113\\.9', "203.\u{200B}0.113.9", '２０３.０.１１３.９', '٢٠٣.٠.١١٣.٩', '203。0。113。9',
    '203.000.113.009', 'version 203.0.113.9', 'ip version: 203.0.113.9', 'v203.0.113.9', '203.0.113.9.25565', '203.0.113.9.jar', 'ban 203.0.113.*', '203.0.113.x', '0xcb.0x00.0x71.0x09', 'http://3405803785/', 'ip=3405803785', 'ip: 0xCB007109', 'ip = [203, 0, 113, 9]', 'address 0313.0.0161.011', '2001-db8--7f3a.ipv6-literal.net', '2001%3Adb8%3A%3A7f3a', '64:ff9b::cb00:7109'] as $text) {
    $gone = (new Cleaner)->clean($text);
    $is("disguised: $text", [1, 0], [substr_count($gone, '[address 1]'), preg_match('~113|7f3a|7109|3405|0161|１１３~u', $gone)]);
}
foreach (['1. 2. 3. 4. steps', '1_20_1_4', 'v5.1.1.0', '1.20.1.x', '0xC0000005', 'rgba(203, 0, 113, 9)', 'teleport 203 64 113 9', 'netmask 255.255.255.0', 'ip: 127.0.0.1', 'libssl.so.1.1.1.2', '05%3A10%3A20', 'password reset to continue', 'password set to expire', 'login attempt failed badly', 'token, value', 'Password for admin: '] as $text) {
    $is("stays: $text", $text, (new Cleaner)->clean($text));
}
foreach (["password (rcon): $x", "Rcon password set to $x", "Temporary password for admin: $x", "admin password generated: $x", "smtp_pass,$x", "\"password\",\"$x\"", "mcrcon -H 1 -p $x list", "login somebody $x"] as $text) {
    $is("said: $text", false, str_contains((new Cleaner)->clean($text), $x));
}
foreach (["Steve issued server command: /login $x", "/register $x $x", "steamcmd +login bob $x", "'pass' : [ '$x' ]", "password =\n    $x", "tokens:\n  - $x\n  - b$x", "forwarding.secret $x"] as $text) {
    $is("covered: $text", false, str_contains((new Cleaner)->clean($text), $x));
}
// Harmless lines stay as they are, letter by letter.
$normal = array_values(array_filter([...file("$here/tests/normal.txt", FILE_IGNORE_NEW_LINES), ...$fine], fn (string $line): bool => ! str_contains($line, '203.0.113.')));
$is('300 of them', true, count(array_unique($normal)) >= 300);
foreach ($normal as $line) {
    $is('harmless', $line, $clean($line, ['Hq7vv2kd', 'x7']));
}

// A pattern that never ends: refused when it is saved, and left out when it got in another way.
$slow = ['match' => '(a|aa)+$', 'test' => ['aaa']] + $own;
foreach (['(a|aa)+$' => 'aaa', '^(\w+\s?)+$' => 'one two', 'map (\S+)+\.$' => 'the map hills.', '(x+x+)+y' => 'xxxy', '(.*,)+\d$' => 'a,b,1'] as $match => $line) {
    $start = microtime(true);
    $is("slow $match", 'rules_slow', $no([['match' => $match, 'test' => [$line]] + $own]));
    $is("and found out quickly $match", true, microtime(true) - $start < 1);
}
foreach (['cannot read (?<name>\S+): .*denied' => 'cannot read map: access denied', '^\[[\d:]+\] .*?error.*code (\d+)$' => '[12:00:00] an error with code 12', '(?i)port (?<port>\d+).*in use' => 'Port 25565 is in use'] as $match => $line) {
    $is("quick $match", null, $no([['match' => $match, 'test' => [$line]] + $own]));
}
foreach ($rules as $rule) {
    $is("the measure lets $rule[id] through", null, $no([['id' => $rule['id'], 'match' => $rule['match'], 'has' => [], 'test' => $rule['test']] + $own]));
}
$hostile = str_repeat(str_repeat('a', 60)."!\n", 20_000);
$many = [];
for ($n = 0; $n < 100; $n++) {
    $many[] = ['id' => "slow-$n"] + $slow;
}
$known = new Known([...Known::read(json_encode($many), false), $own + ['has' => []]]);
$start = microtime(true);
$got = $known->find([$part($hostile."cannot read map hills\n")]);
$took = microtime(true) - $start;
$is('100 slow rules hold nothing: '.round($took, 1), true, $took < 6);
$is('they are named', 100, count($known->slow));
$is('the good one still works', ['my-game'], array_column($got, 'id'));
// Not hopeless, only slow: each line takes some time.
$known = new Known([['match' => '\w*\w*\w*!!', 'has' => []] + $own, ...[]]);
$start = microtime(true);
$known->find([$part($hostile)]);
$is('slow by its number of lines', true, microtime(true) - $start < 3);
$known = new Known([], 0.05);
$known->find([$part(str_repeat("[12:00:01] [Server thread/ERROR]: Could not load a Exception port memory\n", 30_000))]);
$is('the whole check has an end', true, $known->early);
$is('the measure of the engine is as before', '1000000', ini_get('pcre.backtrack_limit'));

// Colours of FiveM and Quake, and numbers.
$is('no colours elsewhere', '10^7 and 2^3', Lines::tidy('10^7 and 2^3'));
$is('numbers there, too', '10^7 and 2^3', Lines::tidy('10^7 and 2^3', true));
$is('colours', ['red white', 'Warning: x', '[script:a] took 10 ms'], [Lines::tidy('^1red ^7white', true), Lines::tidy('Warning^7: x', true), Lines::tidy('[script:a] ^3took 10^7 ms', true)]);

// Signs nobody sees.
$is('direction', 'abc[U+202E]gpj.exe', Lines::tidy("a\u{200F}b\u{200B}c\u{202E}gpj.exe"));
$is('nothing hides from the cleaning', 'password=[password 1]', $clean(Lines::tidy("pass\u{200B}word\u{200F}=hunter2")));
$is('other languages stay', 'می‌خواهم 👨‍👩‍👧 مرحبا', Lines::tidy('می‌خواهم 👨‍👩‍👧 مرحبا'));

// One line larger than the part.
$cut = new ReflectionMethod(Logs\Reader::class, 'cut');
$reader = (new ReflectionClass(Logs\Reader::class))->newInstanceWithoutConstructor();
(new ReflectionProperty(Logs\Reader::class, 'carets'))->setValue($reader, false);
$look = function (string $text, int $from, int $to, int $piece = 7000) use ($cut, $reader): Part {
    $start = $from === 0 ? 0 : $from - 1;
    $keep = new Keep($start, $to);
    foreach (str_split($text, $piece) as $bytes) {
        if (! $keep->take($bytes)) {
            break;
        }
    }
    $keep->end();

    return $cut->invoke($reader, 'x.log', $keep, $keep->from === 0, $start + strlen($keep->body) < strlen($text), strlen($text), false, null);
};
$long = 'start '.str_repeat('x', 100_000);
foreach (['alone' => $long, 'with an end' => "$long\n", 'after another line' => "first\n$long\n", 'after one, open' => "first\n$long"] as $how => $text) {
    $got = $look($text, strlen($text) - 20_000, strlen($text));
    $begin = (int) strpos($text, 'start');
    $is("giant line, $how", [1, true, true, $begin, strlen($text), [strlen($text) - $begin]], [count($got->lines), str_starts_with($got->lines[0], 'start xxx'), preg_match('~ … \+\d+$~u', $got->lines[0]) === 1, $got->from, $got->to, $got->sizes]);
}
$text = "first\n$long\nlast one\n";
$got = $look($text, strlen($text) - 20_000, strlen($text));
$is('what is behind it comes first', ['last one'], $got->lines);
$got = $look($text, $got->from - 20_000, $got->from);
$is('then the long one', [6, 6 + strlen($long) + 1, 1], [$got->from, $got->to, count($got->lines)]);
$is('then what is before it', ['first'], $look($text, 0, $got->from)->lines);
$keep = new Keep(null, null, 20_000);
foreach (str_split("first\n$long\n", 5000) as $bytes) {
    $keep->take($bytes);
}
$keep->end();
$got = $cut->invoke($reader, 'x.log.gz', $keep, false, false, strlen($long) + 7, false, null);
$is('packed, the same', [6, 1, true], [$got->from, count($got->lines), str_starts_with($got->lines[0], 'start xxx')]);

// Places.
$is('fits', [true, true, false, false], [Path::fits('logs/latest.log', 'logs/*.log'), Path::fits('LOGS/Latest.LOG', 'logs/*.log'), Path::fits('logs/a/b.log', 'logs/*.log'), Path::fits("logs/a.log\n", 'logs/*.log')]);
$is('leads', [true, true, false], [Path::leads('logs', 'logs/*/x.log'), Path::leads('logs/a', 'logs/*/x.log'), Path::leads('world', 'logs/*.log')]);
foreach (['../etc/passwd', 'logs/../../x.log', "logs/\0.log"] as $bad) {
    try {
        $is("refused $bad", false, Path::fits(Path::clean($bad), 'logs/*.log'));
    } catch (Throwable) {
        $asked++;
    }
}

// Mends: one certain result, or none.
foreach ([
    'an address' => ['ip', "motd=x\nserver-ip=203.0.113.9\nserver-port=1\n", "motd=x\nserver-ip=\nserver-port=1\n"],
    'with the ends of Windows' => ['ip', "a=1\r\nserver-ip= 203.0.113.9 \r\nb=2\r\n", "a=1\r\nserver-ip=\r\nb=2\r\n"],
    'empty already' => ['ip', "server-ip=\nserver-port=1\n", null],
    'every address' => ['ip', "server-ip=0.0.0.0\n", null],
    'there twice' => ['ip', "server-ip=1.2.3.4\nserver-ip=1.2.3.5\n", null],
    'only a remark' => ['ip', "#server-ip=1.2.3.4\n", null],
    'tabs' => ['tabs', "a:\n\tb: 1\n\tc:\n\t\td: x\n", "a:\n  b: 1\n  c:\n    d: x\n"],
    'tabs and spaces that may mean two things' => ['tabs', "a:\n    b:\n\tc: 1\n", null],
    'tabs inside a text stay' => ['tabs', "a: \"x\ty\"\nb:\n\tc: \"p\tq\"\n", "a: \"x\ty\"\nb:\n  c: \"p\tq\"\n"],
    'tabs, and still broken' => ['tabs', "a:\n\tb: [1\n", null],
    'no tabs' => ['tabs', "a:\n  b: [1\n", null],
    'references' => ['tabs', "a: &x\n\tb: 1\nc: *x\n", null],
    'json' => ['comma', "{\"a\": [1, 2,],\n \"b\": \"x,}\",\n}\n", "{\"a\": [1, 2],\n \"b\": \"x,}\"\n}\n"],
    'json that is whole' => ['comma', '{"a": 1}', null],
    'json with more wrong' => ['comma', "{a: 1,}", null],
    'ends' => ['ends', "#!/bin/bash\r\necho\r\n", "#!/bin/bash\necho\n"],
    'no script' => ['ends', "echo\r\n", null],
    'not utf-8' => ['ip', "server-ip=1.2.3.4\nmotd=\xff\n", null],
] as $what => [$mend, $bytes, $want]) {
    $is("mend: $what", $want, Mend::text($mend, $bytes));
}
$is('mend: a word of Java', "# mine\n# -XX:+UseConcMarkSweepGC\n-Xmx2G\n", Mend::text('flag', "# mine\n-XX:+UseConcMarkSweepGC\n-Xmx2G\n", 'UseConcMarkSweepGC'));
$is('mend: with a value', "# -XX:MaxPermSize=64m\r\n", Mend::text('flag', "-XX:MaxPermSize=64m\r\n", 'MaxPermSize=64m'));
$is('mend: not alone in its line', null, Mend::text('flag', "-Xmx2G -XX:+UseConcMarkSweepGC\n", 'UseConcMarkSweepGC'));
$is('mend: another word that begins alike', null, Mend::text('flag', "-XX:+UseConcMarkSweepGCx\n", 'UseConcMarkSweepGC'));
$is('mend: no word at all', null, Mend::text('flag', "-XX:+A\n", '.*'));
$is('the difference', ['lines' => [['line' => 2, 'before' => '[TAB]b: 1', 'after' => '  b: 1']], 'more' => 0], Mend::difference("a:\n\tb: 1\n", "a:\n  b: 1\n"));
$is('a long difference', [40, 60], (fn (array $both): array => [count($both['lines']), $both['more']])(Mend::difference(str_repeat("a\r\n", 100), str_repeat("a\n", 100))));
foreach (['ip', 'tabs', 'comma', 'ends'] as $mend) {
    foreach (["\t \t{,[\"" => 70_000, '\\"' => 200_000, "a:\n\t" => 60_000, "\t- a\n" => 40_000, ", \n" => 150_000] as $piece => $many) {
        $start = microtime(true);
        Mend::text($mend, '"'.str_repeat($piece, $many));
        Mend::text($mend, str_repeat($piece, $many));
        $is("strange files hold nothing: $mend ".json_encode($piece).' '.round(microtime(true) - $start, 1), true, microtime(true) - $start < 3);
    }
}
// The name of the file stands above the fault.
$known = new Known;
$got = $known->find([$part("[12:00:00 ERROR]: Cannot load plugins/Shop/config.yml\norg.bukkit.configuration.InvalidConfigurationException: while scanning for the next token\n")]);
$is('the file above', 'plugins/Shop/config.yml', $got[0]['values']['file'] ?? null);
// One cause, one finding.
$two = $known->find([$part("[12:00:04] [a/WARN]: **** FAILED TO BIND TO PORT!\n[12:00:04] [a/WARN]: The exception was: java.net.BindException: Cannot assign requested address: bind\n")]);
$is('an address that is not there is no port that is taken', ['address-wrong'], array_column(Logs\Findings::once($two), 'id'));
$say = fn (string $id, string $path, string $level = 'stop'): array => ['id' => $id, 'title' => $id, 'level' => $level, 'path' => $path];
$is('the last run first', [['b', 'logs/latest.log'], ['c', 'console'], ['a', 'logs/latest.log'], ['d', 'console']],
    array_map(fn (array $one): array => [$one['id'], $one['path']], Logs\Findings::once([$say('a', 'logs/latest.log'), $say('b', 'logs/latest.log'), $say('d', 'console', 'problem'), $say('c', 'console'), $say('b', 'console')])));
// What the last run looked like.
$known->find([$part($first."[12:00:01] [a/ERROR]: x\n[12:00:09] [Server thread/INFO]: Done (3.1s)! For help\n[Pterodactyl Daemon]: ---------- Detected server process in a crashed state! ----------\n[Pterodactyl Daemon]: Exit code: 137\n[Pterodactyl Daemon]: Out of memory: false\n")]);
$is('a run', ['ready' => true, 'errors' => 1, 'exit' => 137, 'crashed' => true, 'memory' => false], $known->run);
$known->find([$part("[12:00:01] [a/ERROR]: x\n$first")]);
$is('a run before is not this one', ['ready' => false, 'errors' => 0, 'exit' => null, 'crashed' => false, 'memory' => false], $known->run);

// The sentence about the server.
$now = Carbon\CarbonImmutable::parse('2026-12-26T12:00:00Z');
$quiet = ['ready' => false, 'errors' => 0, 'exit' => null, 'crashed' => false, 'memory' => false];
$file = fn (string $at, string $kind = 'log', string $path = 'logs/latest.log'): array => ['path' => $path, 'size' => 5, 'at' => $at, 'kind' => $kind];
$looked = [['path' => 'logs/latest.log', 'whole' => true], ['path' => 'console', 'whole' => false]];
$say = fn (?string $state, int $up, array $found = [], array $run = [], ?array $files = null, bool $sees = true, ?array $read = null): array => State::say($state, $up, $found, $read ?? $looked, [['path' => 'logs/latest.log'] + $run + $quiet], $files ?? [$file('2026-12-26T11:59:00Z')], $sees, $now);
$stop = ['level' => 'stop', 'path' => 'logs/latest.log'];
$is('state: runs', ['runs', '2026-12-26T11:00:00Z', []], [($got = $say('running', 3600))['word'], $got['since'], $got['missing']]);
$is('state: runs, a hint is no fault', 'runs', $say('running', 3600, [['level' => 'hint'] + $stop])['word']);
$is('state: runs, but', 'runs_but', $say('running', 3600, [['level' => 'problem'] + $stop])['word']);
$is('state: an old log says nothing about this run', ['runs', ['old_log']], [($got = $say('running', 60, [$stop], [], [$file('2026-12-26T09:00:00Z')]))['word'], $got['missing']]);
$is('state: off with a reason', ['off_reason', null], [($got = $say('offline', 0, [$stop]))['word'], $got['since']]);
$is('state: off, nothing known', 'off', $say('offline', 0)['word']);
$is('state: off after a crash', ['off_crash', true], [($got = $say('offline', 0, [], ['crashed' => true, 'exit' => 1]))['word'], in_array(['word' => 'exit', 'value' => 1], $got['seen'], true)]);
$is('state: the node is away', ['unknown', ['node']], [($got = $say(null, 0))['word'], $got['missing']]);
$is('state: starting', ['starting', 'starting_but', 'stopping'], [$say('starting', 0)['word'], $say('starting', 0, [$stop])['word'], $say('stopping', 0)['word']]);
$is('state: what is not known', ['no_log', 'no_right'], $say('offline', 0, [], [], [], false, [])['missing']);
$is('state: only a part', ['part', 'no_console'], $say('offline', 0, [], [], null, true, [['path' => 'logs/latest.log', 'whole' => false]])['missing']);

echo $wrong ? "$wrong of $asked wrong\n" : "unit: $asked checks, all good, ".count($rules)." rules\n";
exit($wrong ? 1 : 0);
