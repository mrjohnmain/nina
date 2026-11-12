<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use MrJohnMain\Nina\Library\VersionManager;
use Throwable;

class CacheNinaVersion extends Command
{
    protected $signature = 'nina:version-cache';

    protected $description = 'Refresh the cached Nina version and available release information';

    public function handle(VersionManager $versions): int
    {
        try {
            $status = $versions->refreshStatus();

            $this->info('Nina version information cached successfully.');
            $this->line('Installed: '.$status['current_label']);
            $this->line('Available tags: '.count($status['tags']));

            if ($status['remote_error']) {
                $this->warn('The installed version was cached, but remote tags could not be retrieved: '.$status['remote_error']);

                return self::FAILURE;
            }

            return self::SUCCESS;
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
