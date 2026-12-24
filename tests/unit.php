<?php

// Rules, reading, unpacking and cleaning without a server. Nothing is written.
// docker cp . <panel>:/tmp/logs-ext && docker exec -u <web user> <panel> php /tmp/logs-ext/tests/unit.php
declare(strict_types=1);

use Logs\Cleaner;
use Logs\Keep;
use Logs\Known;
use Logs\Lines;
use Logs\Part;
use Logs\Path;
use Logs\Scan;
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
$is('enough rules', true, count($rules) >= 40);
$known = new Known;
// As Paper 26.4.1 wrote it for a plugin whose main class is missing (a real server).
$real = "[23:56:48 ERROR]: [ModernPluginLoadingStrategy] Could not load plugin 'Broken.jar' in folder 'plugins'";
$is('Paper 26.4: a plugin that cannot be loaded', ['plugin-java'], array_values(array_column(array_filter($rules, fn (array $one): bool => Known::fits($one, $real) !== null), 'id')));
$languages = ['en', 'ar', 'de', 'fr', 'es', 'ru', 'zh-Hans'];
foreach ($rules as $rule) {
    $is("$rule[id] is tested", true, $rule['test'] !== []);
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
// Only the last run counts, and what did not stop the start is no reason for a server that is off.
$bound = "[12:00:01] [Server thread/WARN]: **** FAILED TO BIND TO PORT!\n";
$first = "[12:00:00] [Server thread/INFO]: Starting minecraft server version 26.4.1\n";
$is('an older run is over', [], $known->find([$part($bound.$first."[12:00:09] [Server thread/INFO]: ok\n")]));
$got = $known->find([$part($first.$bound)]);
$is('port', ['port-taken', 'stop'], [$got[0]['id'] ?? null, $got[0]['level'] ?? null]);
$is('its place', strlen($first), $got[0]['at'] ?? null);
$got = $known->find([$part($first."[12:00:01] [main/ERROR]: java.lang.OutOfMemoryError: Java heap space\n[12:00:09] [Server thread/INFO]: Done (3.1s)! For help, type \"help\"\n")]);
$is('got through its start', 'problem', $got[0]['level'] ?? null);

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

echo $wrong ? "$wrong of $asked wrong\n" : "unit: $asked checks, all good, ".count($rules)." rules\n";
exit($wrong ? 1 : 0);
