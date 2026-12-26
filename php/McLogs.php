<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Http\Client\Response;
use Throwable;

/** mclo.gs, a service of others for Minecraft logs. Only used when the owner of the panel switched it on, and only by a press of a button. */
final class McLogs
{
    private const string API = 'https://api.mclo.gs/1/log';

    /** What they take: 10 MiB and 25,000 lines. More would be cut off there. */
    private const int BYTES = 10 * 1024 * 1024;

    private const int LINES = 25_000;

    /** When they do not say how long: a quarter of an hour. */
    private const int REST = 900;

    public function send(Share $share): void
    {
        $lines = explode("\n", $share->plain());
        $text = implode("\n", array_slice($lines, -self::LINES));
        $answer = $this->ask(fn (): Response => Outside::to(self::API, 20)->asJson()->post(self::API, ['content' => substr($text, -self::BYTES), 'source' => 'Pterodactyl']));
        $id = $answer['id'] ?? null;
        if (($answer['success'] ?? false) !== true || ! is_string($id) || preg_match('~^\w{4,32}$~D', $id) !== 1) {
            throw new Refused('outside_failed', 502);
        }
        $token = $answer['token'] ?? null;
        $share->update([
            'address' => ['link' => "https://mclo.gs/$id", 'id' => $id, 'token' => is_string($token) ? $token : ''],
            // They keep a log for 90 days after somebody last looked at it.
            'ends_at' => now()->addDays(90),
        ]);
        Sent::of($share);
    }

    /**
     * Asks them to delete it. "gone": it is not there any more. "refused": they do not delete this one. "away": nobody can be asked now, for so many seconds.
     *
     * @return array{'gone'|'refused'|'away', int}
     */
    public function delete(Sent $sent, int $seconds = 20): array
    {
        $url = self::API.'/'.$sent->address['id'];
        try {
            $answer = Outside::to($url, $seconds)->withToken($sent->address['token'])->delete($url);
        } catch (Throwable) {
            return ['away', self::REST];
        }
        $status = $answer->status();
        if (in_array($status, [404, 410], true)) {
            return ['gone', 0];
        }
        if ($status === 408 || $status === 429 || $status >= 500) {
            return ['away', self::rest((string) $answer->header('Retry-After'))];
        }
        $said = $answer->successful() && strlen($answer->body()) < 64 * 1024 ? $answer->json() : null;

        return [is_array($said) && ($said['success'] ?? false) === true ? 'gone' : 'refused', 0];
    }

    /** Seconds or a date. Never less than a minute, never more than a week, whatever stands there. */
    private static function rest(string $after): int
    {
        $after = trim($after);
        if ($after === '') {
            return self::REST;
        }
        $seconds = ctype_digit($after) ? (int) substr($after, 0, 9) : strtotime($after);
        if ($seconds === false) {
            return self::REST;
        }

        return max(60, min(7 * 86400, ctype_digit($after) ? $seconds : $seconds - now()->getTimestamp()));
    }

    /**
     * @param  callable(): Response  $question
     * @return array<string, mixed>
     */
    private function ask(callable $question): array
    {
        try {
            $answer = $question();
        } catch (Throwable) {
            throw new Refused('outside_unsure', 502);
        }

        return $answer->successful() && strlen($answer->body()) < 64 * 1024 ? (array) $answer->json() : [];
    }
}
