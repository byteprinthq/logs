<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Support\Facades\Cache;
use Pterodactyl\Exceptions\Extensions\InvalidExtensionException;
use Pterodactyl\Models\Extension;
use Throwable;

/** The extension is being removed. Without it nobody asks mclo.gs any more, so it says once how many logs still lie there. */
final class Going
{
    public static function ask(): void
    {
        try {
            $count = Sent::query()->count();
            // byp takes an extension out again when putting it in went wrong. Nothing may stand in the way of that.
            $new = Extension::query()->where('identifier', 'logs')->where('created_at', '>', now()->subHour())->exists();
        } catch (Throwable) {
            return;
        }
        if ($count > 0 && ! $new && Cache::add('logs:going', true, 900)) {
            throw new InvalidExtensionException(Owner::say('going', ['count' => $count]));
        }
    }
}
