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
    }

    public function delete(Share $share): void
    {
        $token = $share->address['token'] ?? '';
        if ($token === '') {
            throw new Refused('outside_no_key', 422);
        }
        $url = self::API.'/'.$share->address['id'];
        try {
            $answer = $this->ask(fn (): Response => Outside::to($url, 20)->withToken($token)->delete($url), [404]);
        } catch (Refused) {
            throw new Refused('outside_stays', 502);
        }
        if (($answer['success'] ?? false) !== true) {
            throw new Refused('outside_stays', 502);
        }
    }

    /** For an ended one: whether it is gone there, or was never ours to delete. */
    public function forget(Share $share): bool
    {
        if (($share->address['token'] ?? '') === '') {
            return true;   // without a key nobody can; they delete it themselves when nobody looks at it
        }
        try {
            $this->delete($share);

            return true;
        } catch (Refused) {
            return false;
        }
    }

    /**
     * @param  callable(): Response  $question
     * @param  list<int>  $gone  answers that mean: it is not there any more
     * @return array<string, mixed>
     */
    private function ask(callable $question, array $gone = []): array
    {
        try {
            $answer = $question();
        } catch (Throwable) {
            throw new Refused('outside_unsure', 502);
        }
        if (in_array($answer->status(), $gone, true)) {
            return ['success' => true];
        }

        return $answer->successful() && strlen($answer->body()) < 64 * 1024 ? (array) $answer->json() : [];
    }
}
