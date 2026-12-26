<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Http\JsonResponse;

/** Logs that are still to be deleted at mclo.gs, of all servers, also of those that are gone. */
final class AdminController
{
    public function index(): JsonResponse
    {
        return new JsonResponse(['count' => Sent::open()->count(), 'open' => Sent::open()->orderByRaw('case when given_up_at is null then 1 else 0 end')->orderBy('ended_at')->orderBy('id')->limit(200)->get()->map(fn (Sent $one): array => $one->shown())]);
    }

    /** One more try, also where the panel has given up. */
    public function retry(int $sent, McLogs $outside): JsonResponse
    {
        $one = Sent::open()->findOrFail($sent);
        if (Sent::rests()) {
            throw new Refused('outside_rests', 503);
        }
        if (! $one->forget($outside, 20)) {
            throw new Refused('outside_stays', 502);
        }

        return new JsonResponse(null, 204);
    }
}
