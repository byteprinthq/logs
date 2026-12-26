// node tests/log.test.mjs
import assert from 'node:assert/strict';
import { fold, hits, join, lineAt, places, time, MOST_BYTES } from '../src/log.ts';

const part = (lines, marks, from = 0, more = {}) => {
    const sizes = lines.map((line) => new TextEncoder().encode(line).length + 1);
    return { from, to: from + sizes.reduce((a, b) => a + b, 0), size: null, lines, sizes, marks, open: false, afresh: false, limit: false, broken: false, ...more };
};
assert.deepEqual(time('[12:00:01] [Server thread/INFO]: Done'), ['12:00:01', '[Server thread/INFO]: Done']);
assert.deepEqual(time('[12:00:01 WARN]: Slow'), ['12:00:01', '[WARN]: Slow']);
assert.deepEqual(time('2026-12-23 12:00:01.123 [INFO] x'), ['2026-12-23 12:00:01.123', '[INFO] x']);
assert.deepEqual(time('L 12/23/2026 - 12:00:00: [SM] x'), ['12/23/2026 - 12:00:00', '[SM] x']);
assert.deepEqual(time('no time 12:00:00 here'), ['', 'no time 12:00:00 here']);
assert.deepEqual(time('[23Dec2026 12:00:01.123] [main/INFO] [x/]: y'), ['23Dec2026 12:00:01.123', '[main/INFO] [x/]: y']);

const never = { onlyProblems: false, open: () => false };
const trace = ['[1] bad', 'java.lang.X: y', '\tat a', '\tat b', '\tat c', '\tat d', 'Caused by: z', '\tat e', 'fine'];
const marks = 'eesssscsi';
assert.deepEqual(fold(part(trace, marks), never).map((r) => [r.line, r.steps]), [[0, 0], [1, 0], [2, 0], [3, 3], [6, 0], [7, 0], [8, 0]]);
assert.equal(fold(part(trace, marks), { onlyProblems: true, open: () => false }).at(-1).line, 7);
assert.equal(fold(part(trace, marks), { onlyProblems: false, open: (n) => n === 4 }).length, trace.length);

const again = ['[12:00:01] [A/WARN]: slow', '[12:00:02] [A/WARN]: slow', '[12:00:03] [A/WARN]: slow', '[12:00:04] [A/INFO]: ok'];
assert.deepEqual(fold(part(again, 'wwwi'), never).map((r) => [r.line, r.times]), [[0, 3], [3, 1]]);
const twice = ['X: y', '\tat a', 'X: y', '\tat a'];
assert.deepEqual(fold(part(twice, 'eses'), never).map((r) => [r.line, r.times]), [[0, 2], [1, 1]]);
assert.equal(fold(part(['', '', ''], 'nnn'), never).length, 3);

const a = part(['one', 'zwei ü'], 'nn', 10);
assert.deepEqual([...places(a)], [10, 14, 22]);
assert.deepEqual([lineAt(places(a), 9), lineAt(places(a), 10), lineAt(places(a), 13), lineAt(places(a), 14), lineAt(places(a), 21), lineAt(places(a), 22)], [-1, 0, 0, 1, 1, -1]);
const b = part(['three'], 'e', 22);
assert.deepEqual(join(a, b, 'second').lines, ['one', 'zwei ü', 'three']);
// The last line was still being written: it comes again from its start.
const open = part(['one', 'tw'], 'nn', 0, { open: true });
open.sizes[1] = 2; open.to = 6;
const rest = part(['two', 'three'], 'nn', 4);
assert.deepEqual(join(open, rest, 'second').lines, ['one', 'two', 'three']);
assert.equal(places(join(open, rest, 'second')).at(-1), 14);
const big = (from) => part(Array.from({ length: 6 }, () => 'x'.repeat(1024 * 1024 - 1)), 'nnnnnn', from);
const late = join(big(0), big(6 * 1024 * 1024), 'second');
assert.equal(late.to - late.from, MOST_BYTES);
assert.equal(late.to, 12 * 1024 * 1024);
const early = join(big(0), big(6 * 1024 * 1024), 'first');
assert.deepEqual([early.from, early.to], [0, MOST_BYTES]);
assert.deepEqual(hits(['An Error', 'none', 'error'], 'ERR'), [0, 2]);

const many = part(Array.from({ length: 120_000 }, (_, n) => `[12:00:01] [Server thread/INFO]: line ${n}`), 'i'.repeat(120_000));
const begin = performance.now();
fold(many, never);
assert.ok(performance.now() - begin < 500, 'folding 120,000 lines takes too long');
console.log('log: all good');

// The console page: every rule finds its own lines there too, and nothing in everyday lines.
import { readFileSync } from 'node:fs';
import { pick } from '../scripts/signs.mjs';
import { watcher } from '../src/watch.ts';

const all = JSON.parse(readFileSync('data/rules.json', 'utf8')).rules;
for (const rule of all) {
    for (const line of rule.test) assert.equal(watcher(pick()).line(`\u001b[33m${line}\u001b[0m`), rule.level === 'hint' ? null : 'sign', `${rule.id}: ${line}`);
    for (const line of rule.not) if (rule.level !== 'hint') assert.ok(!new RegExp(rule.match).test(line), `${rule.id} not: ${line}`);
}
const quiet = watcher(pick());
for (const line of readFileSync('tests/fine.txt', 'utf8').split('\n')) assert.notEqual(quiet.line(line), 'sign', line);
const one = watcher(pick(), ['map is gone']);
assert.equal(one.line('java.lang.OutOfMemoryError: Java heap space'), 'sign');
assert.equal(one.line('java.lang.OutOfMemoryError: Java heap space'), null);
assert.equal(one.line('[12:00:00] [Server thread/INFO]: Starting minecraft server version 26.4.1'), 'start');
assert.equal(one.line('java.lang.OutOfMemoryError: Java heap space'), 'sign');
assert.equal(one.line('my game: map is gone'), 'sign');
assert.equal(one.line('\u001b[33m\u001b[1m[Pterodactyl Daemon]: ---------- Detected server process in a crashed state! ----------\u001b[0m'), 'sign');
for (const line of ['[12:00:00 INFO]: <Steve> Starting minecraft server version 1', '<Steve> java.lang.OutOfMemoryError: Metaspace', '[CHAT] Steve[76561198000000001] : FAILED TO BIND TO PORT']) assert.equal(one.line(line), null, line);
let started = performance.now();
for (let n = 0; n < 100_000; n++) one.line(`[12:00:0${n % 10}] [Server thread/INFO]: Steve ${n} went to the village and Permission was not asked`);
const took = performance.now() - started;
assert.ok(took < 3000, `100,000 lines took ${took} ms`);
started = performance.now();
for (const rule of all) one.line(`${rule.has[0]} ${rule.has[0]}`.padEnd(200_000, 'a: ('));
assert.ok(performance.now() - started < 2000, 'long lines');
console.log(`signs: ${all.length} rules, 100,000 lines in ${Math.round(took)} ms`);
