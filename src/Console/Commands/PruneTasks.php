<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use MrJohnMain\Nina\Library\BackgroundTask;

class PruneTasks extends Command
{
    private const KEEP_MINUTES = 60;

    protected $signature = 'nina:prune-tasks';

    protected $description = 'Remove results nobody collected, and work a crashed worker abandoned';

    public function handle(): int
    {
        foreach (glob(BackgroundTask::root().'/*', GLOB_ONLYDIR) ?: [] as $directory) {
            if (filemtime($directory) < now()->subMinutes(self::KEEP_MINUTES)->timestamp) {
                File::deleteDirectory($directory);
            }
        }

        return self::SUCCESS;
    }
}
