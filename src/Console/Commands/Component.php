<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use MrJohnMain\Nina\Library\Component as Components;

/**
 * Lists a site's components, and turns them on and off through its .env file.
 */
class Component extends Command
{
    protected $signature = 'nina:component
        {name? : The component to change}
        {--enable : Turn it on, and create its tables}
        {--disable : Turn it off, which leaves its tables and data alone}';

    protected $description = 'List the components, or turn one on or off';

    public function handle(): int
    {
        $name = $this->argument('name');
        $known = array_keys(config('nina.components'));

        if (! $name) {
            $this->table(['Component', 'On'], array_map(fn ($component) => [$component, Components::use($component) ? 'yes' : ''], $known));

            return self::SUCCESS;
        }

        if (! in_array($name, $known)) {
            $this->error("There is no component called $name. There are: ".implode(', ', $known));

            return self::FAILURE;
        }

        if ($this->option('enable') === $this->option('disable')) {
            $this->line($name.' is '.(Components::use($name) ? 'on' : 'off').'. Use --enable or --disable to change it.');

            return self::SUCCESS;
        }

        $this->writeSetting('COMPONENT_'.strtoupper($name), $this->option('enable') ? 'true' : 'false');
        $this->warnIfSiteConfigWins($name);
        Process::path(base_path())->run([PHP_BINARY, 'artisan', 'config:clear']);

        if ($this->option('disable')) {
            $this->info("$name is off. Its tables and data have been left alone.");

            return self::SUCCESS;
        }

        // In a new process, as this one started without the component's migrations
        $migrated = Process::path(base_path())->run([PHP_BINARY, 'artisan', 'migrate', '--force']);

        if ($migrated->failed()) {
            $this->error($migrated->errorOutput() ?: $migrated->output());

            return self::FAILURE;
        }

        $this->info("$name is on, and its tables are ready.");

        return self::SUCCESS;
    }

    private function writeSetting(string $key, string $value): void
    {
        $path = app()->environmentFilePath();
        $contents = File::exists($path) ? File::get($path) : '';
        $line = $key.'='.$value;
        $pattern = '/^'.preg_quote($key, '/').'=.*$/m';

        File::put($path, preg_match($pattern, $contents)
            ? preg_replace($pattern, $line, $contents)
            : rtrim($contents)."\n".$line."\n");
    }

    private function warnIfSiteConfigWins(string $name): void
    {
        $config = config_path('nina.php');

        if (File::exists($config) && preg_match("/['\"]components['\"]\s*=>\s*\[[^\]]*['\"]".preg_quote($name, '/')."['\"]\s*=>/s", File::get($config))) {
            $this->warn("config/nina.php also sets $name, and that wins over .env. Change it there.");
        }
    }
}
