<?php

namespace MrJohnMain\Nina\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

/**
 * A site adds to the schedule from its own provider, with
 * $this->callAfterResolving(Schedule::class, fn ($schedule) => ...).
 */
class Kernel extends ConsoleKernel
{
    private const FAILED_JOB_HOURS = 24 * 30;

    protected function schedule(Schedule $schedule)
    {
        $schedule->command('nina:prune-logs')->daily();
        $schedule->command('nina:prune-tasks')->hourly();

        if (config('nina.components.commerce')) {
            $schedule->command('nina:reconcile-orders')->everyTenMinutes()->withoutOverlapping();
        }

        $schedule->command('queue:prune-failed', ['--hours' => self::FAILED_JOB_HOURS])->daily();
    }

    protected function commands()
    {
        if (is_dir(app_path('Console/Commands'))) {
            $this->load(app_path('Console/Commands'));
        }

        if (is_file(base_path('routes/console.php'))) {
            require base_path('routes/console.php');
        }
    }
}
