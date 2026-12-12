<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

/**
 * Serves NINA's documentation, which needs nothing of the site's to be running.
 */
class Docs extends Command
{
    private const SITE = __DIR__.'/../../../docs/site';

    protected $signature = 'nina:docs
        {--path : Only show where the documentation is, to open it directly}
        {--port=8088 : The port to serve it on}';

    protected $description = 'Browse NINA\'s documentation';

    public function handle(): int
    {
        $site = realpath(self::SITE);

        if ($this->option('path')) {
            $this->line($site.'/index.html');

            return self::SUCCESS;
        }

        $address = '127.0.0.1:'.(int) $this->option('port');
        $this->info("NINA's documentation is at http://$address. Press Ctrl+C to stop.");

        return Process::forever()->tty(Process::isTtySupported())
            ->run([PHP_BINARY, '-S', $address, '-t', $site], fn ($type, $output) => $this->output->write($output))
            ->exitCode();
    }
}
