<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Translation\FileLoader;
use Pterodactyl\Events\Extensions\ExtensionRemoving;
use Pterodactyl\Extensions\ExtensionProvider;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\Subuser;
use Pterodactyl\Models\User;
use Pterodactyl\Services\Extensions\ExtensionSettingsDefinition;

final class LogsProvider extends ExtensionProvider
{
    public function boot(): void
    {
        Named::orStop($this->id(), $this->extensionPath());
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
        Along::with($this->id(), Owner::along(...));
        // A person who loses the right loses the links at once, and not only when the next cleaning comes.
        $ends = function (Subuser $subuser): void {
            [$user, $server] = [$subuser->user_id, $subuser->server_id];
            DB::afterCommit(function () use ($user, $server): void {
                // Removing the extension takes the right away as well, and by then its files are gone.
                if (! class_exists(Share::class)) {
                    return;
                }
                foreach (Share::query()->where('server_id', $server)->where('user_id', $user)->where('ends_at', '>', now())->get() as $share) {
                    if (! $share->allowed()) {
                        $share->finish('right');
                    }
                }
            });
        };
        Subuser::updated($ends);
        Subuser::deleted($ends);
        // The links go with the row of the server, and with them everything here. The key to a log at mclo.gs stays, and is used by the cleaning.
        Server::deleted(static fn (Server $server) => rescue(fn () => Sent::endAll('server_id', $server->id, 'server')));
        User::deleted(static fn (User $user) => rescue(fn () => Sent::endAll('user_id', $user->id, 'person')));
        Event::listen(static function (ExtensionRemoving $event): void {
            if ($event->manifest->id === 'logs') {
                Going::ask();
            }
        });
        $this->registerCommands([CleanCommand::class]);
        $this->registerSchedule(fn (Schedule $schedule) => $schedule->call(CleanCommand::plan(...))->cron('3-59/10 * * * *')->when(CleanCommand::waits(...))->name('logs:clean')->withoutOverlapping(10));
    }
}
