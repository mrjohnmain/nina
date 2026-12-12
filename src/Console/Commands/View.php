<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use MrJohnMain\Nina\Foundation\ViewFinder;

/**
 * Copies one of NINA's views into the site, where it replaces NINA's own.
 */
class View extends Command
{
    private const VIEWS = __DIR__.'/../../../resources/views';

    protected $signature = 'nina:view
        {name? : The view, such as post.show or layouts.app}
        {--list= : List the views whose name contains this, or all of them with --list=.}
        {--force : Replace the site\'s copy if it has one}';

    protected $description = 'Copy one of NINA\'s views into the site to change it';

    public function handle(): int
    {
        $root = realpath(self::VIEWS);

        if ($this->option('list') !== null) {
            collect(File::allFiles($root))
                ->map(fn ($file) => str_replace('/', '.', substr($file->getRelativePathname(), 0, -strlen('.blade.php'))))
                ->reject(fn ($view) => ViewFinder::belongsToAdmin($view))
                ->filter(fn ($view) => $this->option('list') === '.' || str_contains($view, $this->option('list')))
                ->sort()
                ->each(fn ($view) => $this->line($view));

            return self::SUCCESS;
        }

        $name = $this->argument('name');

        if (! $name) {
            $this->error('Name a view, or use --list= to find one.');

            return self::FAILURE;
        }

        if (ViewFinder::belongsToAdmin($name)) {
            $this->error('The admin area is the same on every site. Add to it through nina.json instead, as "The admin area" in the documentation describes.');

            return self::FAILURE;
        }

        $relative = str_replace('.', '/', $name).'.blade.php';
        $source = $root.'/'.$relative;
        $target = resource_path('views/vendor/nina/'.$relative);

        if (! File::exists($source)) {
            $this->error("NINA has no view called $name. Use --list=".last(explode('.', $name)).' to look for it.');

            return self::FAILURE;
        }

        if (File::exists($target) && ! $this->option('force')) {
            $this->error('The site already has '.$target.'. Use --force to replace it.');

            return self::FAILURE;
        }

        File::ensureDirectoryExists(dirname($target));
        File::copy($source, $target);
        $this->info('Copied to '.substr($target, strlen(base_path()) + 1).', which now replaces nina::'.$name.'.');

        return self::SUCCESS;
    }
}
