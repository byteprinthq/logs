<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Translation\FileLoader;
use Pterodactyl\Extensions\ExtensionProvider;
use Pterodactyl\Models\Subuser;
use Pterodactyl\Services\Extensions\ExtensionSettingsDefinition;

final class LogsProvider extends ExtensionProvider
{
    public function boot(): void
    {
        $this->loadExtensionTranslations();
        $this->loadExtensionViews();
        // The sentences for the activity log of the panel, which only reads its own files.
        $loader = $this->app->make('translator')->getLoader();
        if ($loader instanceof FileLoader) {
            $loader->addPath($this->extensionPath('resources', 'activity'));
        }
        $this->registerSettings(new ExtensionSettingsDefinition($this->settings(), Owner::form()));
        $this->registerPermissions((string) trans('ext-logs::settings.rights'), ['share' => (string) trans('ext-logs::settings.right_share')]);
        // Only for our own addresses: routes nobody asks for make every page of the panel slower.
        if (OwnRoutes::needed($this->id())) {
            $this->registerApiRoutes();
            $this->registerWebRoutes($this->extensionPath('routes', 'guest.php'));
        }
        // A person who loses the right loses the links at once, and not only when the next cleaning comes.
        $ends = function (Subuser $subuser): void {
            [$user, $server] = [$subuser->user_id, $subuser->server_id];
            DB::afterCommit(function () use ($user, $server): void {
                foreach (Share::query()->where('server_id', $server)->where('user_id', $user)->where('ends_at', '>', now())->get() as $share) {
                    if (! $share->allowed()) {
                        $share->finish();
                    }
                }
            });
        };
        Subuser::updated($ends);
        Subuser::deleted($ends);
        $this->registerCommands([CleanCommand::class]);
        $this->registerSchedule(fn (Schedule $schedule) => $schedule->command('logs:clean')->everyTenMinutes()->when(CleanCommand::waits(...))->withoutOverlapping(10)->runInBackground());
    }
}
