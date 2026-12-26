<?php

declare(strict_types=1);

namespace Logs;

use GuzzleHttp\Psr7\Utils;
use Illuminate\Contracts\Cache\Lock;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Psr\Http\Message\ResponseInterface;
use Pterodactyl\Contracts\Servers\ReadsServerLogs;
use Pterodactyl\Exceptions\Http\Connection\DaemonConnectionException;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;
use Pterodactyl\Services\Daemon\DaemonConnection;
use Throwable;

/**
 * Reads parts of files through Wings. Wings always sends a file from its start, so what comes before the part goes by without being stored,
 * and the transfer ends right behind it.
 */
final readonly class Reader
{
    /** The most that goes to the browser in one piece. */
    public const int PART = 2 * 1024 * 1024;

    private const int MOST_LINES = 40_000;

    /** From here on a person reads one file at a time. */
    private const int BIG = 32 * 1024 * 1024;

    private const int SECONDS = 50;

    private bool $carets;

    public function __construct(private Server $server, private User $user)
    {
        $this->carets = Finder::carets($server);
    }

    /**
     * Without a place: the end of the file. `from` and `to` are places between two lines, `at` is any place, and what is around it comes.
     *
     * @param  array{from?: int, to?: int, at?: int}  $where
     */
    public function part(string $path, array $where = [], int $bytes = 1024 * 1024): Part
    {
        $bytes = min($bytes, self::PART);
        $exact = isset($where['from']);
        $from = $where['from'] ?? (isset($where['to']) ? max(0, $where['to'] - $bytes) : (isset($where['at']) ? max(0, $where['at'] - intdiv($bytes, 2)) : null));
        $to = $from === null ? null : ($where['to'] ?? $from + $bytes);
        // One byte more in front tells whether the part begins with a whole line.
        $start = $from === null || $exact || $from === 0 ? $from : $from - 1;
        $packed = self::packed($path);
        [$keep, $size, $unpack] = $this->stream($path, function (int $size) use ($start, $to, $bytes, $packed, $exact): Keep {
            if ($start !== null) {
                return new Keep($start, $packed || $exact ? $to : min($to, max($start, $size)));
            }

            return $packed ? new Keep(null, null, $bytes) : new Keep(max(0, $size - $bytes - 1), $size);
        });
        if ($packed) {
            // Only somebody who read to the end knows how much is in it.
            $size = $unpack->cut || $keep->at < (int) $to || $to === null ? $keep->at : null;
        }
        if ($exact && $size !== null && $size < $from) {
            // The file is shorter than before: the server began a new one.
            return $this->part($path, [], $bytes)->afresh();
        }
        $end = $keep->from + strlen($keep->body);

        return $this->cut($path, $keep, $exact || $keep->from === 0, $size === null || $end < $size, $size, isset($where['from']), $unpack);
    }

    /**
     * The start and the end of a file, for a look at what went wrong.
     *
     * @return list<Part>
     */
    public function ends(string $path, int $first = 512 * 1024, int $last = self::PART): array
    {
        $packed = self::packed($path);
        [$keep, $size, $unpack] = $this->stream($path, fn (int $size): Keep => $packed ? new Keep(null, null, $last, $first)
            : ($size <= $first + $last ? new Keep(0, $size) : new Keep($size - $last, $size, 0, $first)));
        $size = $packed ? $keep->at : $size;
        $parts = $keep->head === '' ? [] : [$this->cut($path, (new Keep(0, null))->with($keep->head), true, true, $size, true)];

        return [...$parts, $this->cut($path, $keep, $keep->from === 0, false, $size, false, $unpack)];
    }

    /** @return array{hits: list<array<string, mixed>>, found: int, early: bool, cut: bool} */
    public function find(string $path, ?string $text, int $most = 500): array
    {
        $scan = $text === null ? new Scan(Lines::PROBLEM, $most, self::SECONDS - 5, true, $this->carets) : Scan::text($text, $most, self::SECONDS - 5, $this->carets);
        [, , $unpack] = $this->stream($path, fn (): Scan => $scan);

        return ['hits' => array_slice($scan->hits, -$most), 'found' => $scan->found, 'early' => $scan->early, 'cut' => $unpack?->cut ?? false];
    }

    /** What the console showed last. Some problems never reach a file. */
    public function console(ReadsServerLogs $logs): Part
    {
        try {
            $body = implode("\n", $logs->read($this->server));
        } catch (DaemonConnectionException $no) {
            // Between two runs there is no container to read from, and the node says 500. Silence is something else.
            $body = $no->getStatusCode() < 502 ? '' : throw $no;
        }

        return Part::of('', 0, $body === '' ? '' : $body."\n", strlen($body) + 1, carets: $this->carets);
    }

    public static function packed(string $path): bool
    {
        return str_ends_with(strtolower($path), '.gz');
    }

    /** @param bool $whole the part begins with a whole line; @param bool $more the file goes on behind it */
    private function cut(string $path, Keep $keep, bool $whole, bool $more, ?int $size, bool $keepStart, ?Unpack $unpack = null): Part
    {
        [$from, $body] = [(int) $keep->from, $keep->body];
        [$limit, $broken] = [$unpack?->cut ?? false, $unpack?->broken ?? false];
        $first = strpos($body, "\n");
        $last = strrpos($body, "\n");
        // One line is larger than the whole part, so there is no whole line in it to show.
        if (! $whole && $body !== '' && $first !== 0 && strlen($body) > Lines::LONGEST && ($first === false || $first === ($more ? $last : strlen($body) - 1))) {
            $to = $from + ($first === false ? strlen($body) : $first + 1);

            return Part::giant($path, $keep->lineAt, $to, $keep->line.substr($body, 0, max(0, Lines::LONGEST - strlen($keep->line))), $to - $keep->lineAt, $first === false, $size, $this->carets);
        }
        if (! $whole && $first !== false) {
            $from += $first + 1;
            $body = substr($body, $first + 1);
        }
        if ($more && ($line = strrpos($body, "\n")) !== false) {
            $body = substr($body, 0, $line + 1);
        }
        while (substr_count($body, "\n") > self::MOST_LINES) {
            $half = strpos($body, "\n", intdiv(strlen($body), 2)) + 1;
            $from += $keepStart ? 0 : $half;
            $body = $keepStart ? substr($body, 0, $half) : substr($body, $half);
        }

        return Part::of($path, $from, $body, $size, $limit, $broken, $this->carets);
    }

    /**
     * @param  callable(int): Taker  $make  gets the size of the file on the disk
     * @return array{0: covariant Taker, 1: int, 2: Unpack|null}
     */
    private function stream(string $path, callable $make): array
    {
        $most = Owner::number('megabytes') * 1024 * 1024;
        $packed = self::packed($path);
        $taker = $unpack = $refused = null;
        $size = 0;
        $enough = false;
        /** @var Lock|null $lock */
        $lock = null;
        $sink = Utils::streamFor(fopen('php://memory', 'r+'));
        $sink = \GuzzleHttp\Psr7\FnStream::decorate($sink, ['write' => function (string $bytes) use (&$taker, &$unpack, &$enough): int {
            if ($taker !== null && ! ($unpack ?? $taker)->take($bytes)) {
                $enough = true;

                return 0;   // ends the transfer
            }

            return strlen($bytes);
        }]);
        set_time_limit(self::SECONDS + 30);
        try {
            DaemonConnection::forNode($this->server->node)->request('GET', "/api/servers/{$this->server->uuid}/files/contents", [
                'query' => ['file' => '/'.$path],
                'timeout' => self::SECONDS,
                'sink' => $sink,
                'on_headers' => function (ResponseInterface $response) use ($make, $most, $packed, &$taker, &$unpack, &$size, &$refused, &$lock): void {
                    if ($response->getStatusCode() !== 200) {
                        return;
                    }
                    $size = (int) $response->getHeaderLine('Content-Length');
                    if ($size > $most) {
                        throw $refused = new Refused('too_big', 422, ['size' => (string) Owner::number('megabytes')]);
                    }
                    if ($size > self::BIG) {
                        $lock = Cache::lock("logs:big:{$this->user->id}", self::SECONDS + 10);
                        try {
                            // The page asks for the log and for known problems at the same time: one waits for the other.
                            $lock->block(20);
                        } catch (LockTimeoutException) {
                            $lock = null;
                            throw $refused = new Refused('busy', 429);
                        }
                    }
                    $taker = $make($size);
                    $unpack = $packed ? new Unpack($taker, $most) : null;
                },
            ]);
        } catch (Throwable $problem) {
            if ($refused !== null) {
                throw $refused;
            }
            if (! $enough) {
                throw match (true) {
                    $problem instanceof DaemonConnectionException && ($problem->getStatusCode() === 404 || $problem->getStatusCode() === 500 && $this->gone($path)) => app(Finder::class)->missing($this->server, $path),
                    $taker !== null => new Refused('too_slow', 504),
                    default => $problem,
                };
            }
        } finally {
            $lock?->release();
        }
        if ($taker === null) {
            throw app(Finder::class)->missing($this->server, $path);
        }
        $taker->end();

        return [$taker, $size, $unpack];
    }

    /** Wings answers "500" for a file that is not there, so a look into the list tells. */
    private function gone(string $path): bool
    {
        return ! in_array($path, array_column(app(Finder::class)->all($this->server, true), 'path'), true);
    }
}
