<?php

/**
 * Builds the documentation in docs/site from the Markdown in docs/source, adding reference
 * pages generated from the code itself so that they cannot drift. Run with composer docs.
 */

use League\CommonMark\GithubFlavoredMarkdownConverter;
use MrJohnMain\Nina\Tests\FeatureTestCase;

require __DIR__.'/../vendor/autoload.php';

// Tests on MySQL build these pages too, and the tables page must not touch their database
putenv('NINA_TEST_MYSQL_DATABASE');
unset($_ENV['NINA_TEST_MYSQL_DATABASE'], $_SERVER['NINA_TEST_MYSQL_DATABASE']);

const NAVIGATION = [
    'Start here' => ['index', 'getting-started', 'cli'],
    'Building a site' => ['templates', 'routing', 'configuration', 'frontend', 'extending'],
    'Features' => ['components', 'content', 'users', 'forms-widgets', 'shop', 'shop-recipes', 'commerce', 'billing', 'background-tasks', 'admin', 'nina-json'],
    'Running a site' => ['security', 'operations', 'upgrading', 'troubleshooting'],
    'Reference' => ['reference-routes', 'reference-config', 'reference-php', 'reference-tables', 'reference-views'],
];

const REFERENCE_SOURCES = [
    'Libraries' => 'src/Library',
    'Helpers' => 'src/Helpers',
    'Model traits' => 'src/Traits',
    'Controller traits' => 'src/Traits/Controller',
    'Widgets' => 'src/Widgets',
    'Interfaces' => 'src/Interfaces',
];

/** Internal to NINA's upgrader and not meant for a site to call. */
const INTERNAL_CLASSES = ['Git', 'VersionManager', 'UpgradeState', 'Migrations'];

const SKIPPED_METHODS = ['boot', 'register', '__construct', 'up', 'down', 'handle'];

const SEARCH_TEXT_LENGTH = 6000;

$root = dirname(__DIR__);
$output = $argv[1] ?? __DIR__.'/site';

function docblockSummary(string $docblock): string
{
    foreach (explode("\n", $docblock) as $line) {
        $line = trim($line, " *\t\r/");

        if ($line !== '' && ! str_starts_with($line, '@')) {
            return $line;
        }
    }

    return '';
}

function phpReferencePage(string $root): string
{
    $markdown = "# PHP reference\n\nGenerated from the code. Every class is in the `MrJohnMain\\Nina` namespace, and only public methods are listed. Accessors such as `getLiveAttribute()` are read as `\$record->live`.\n";

    foreach (REFERENCE_SOURCES as $heading => $directory) {
        $markdown .= "\n## $heading\n";

        foreach (glob($root.'/'.$directory.'/*.php') as $file) {
            $class = basename($file, '.php');

            if (in_array($class, INTERNAL_CLASSES)) {
                continue;
            }

            $methods = [];
            preg_match_all('/(\/\*(?:(?!\*\/).)*?\*\/\s*)?public\s+(static\s+)?function\s+(\w+)\s*\(([^)]*)\)/s', file_get_contents($file), $matches, PREG_SET_ORDER);

            foreach ($matches as [, $docblock, $static, $method, $arguments]) {
                if (! in_array($method, SKIPPED_METHODS) && ! str_starts_with($method, '__')) {
                    $methods[] = '| `'.($static ? '::' : '->').$method.'('.trim(preg_replace('/\s+/', ' ', str_replace('|', '\|', $arguments))).')` | '.str_replace('|', '\|', docblockSummary($docblock)).' |';
                }
            }

            if ($methods) {
                $namespace = str_replace('/', '\\', substr($directory, 4));
                $markdown .= "\n### $class\n\n`MrJohnMain\\Nina\\$namespace\\$class`\n\n| Method | What it does |\n| --- | --- |\n".implode("\n", $methods)."\n";
            }
        }
    }

    $markdown .= "\n## Models\n\nEvery model is in `MrJohnMain\\Nina\\Models`, with the NINA traits it uses.\n\n| Model | Traits |\n| --- | --- |\n";

    foreach (glob($root.'/src/Models/*.php') as $file) {
        preg_match_all('/Traits\\\\(\w+)/', file_get_contents($file), $traits);
        $markdown .= '| `'.basename($file, '.php').'` | '.implode(', ', array_map(fn ($trait) => '`'.$trait.'`', array_unique($traits[1])))." |\n";
    }

    return $markdown;
}

function tablesPage(string $root): string
{
    $markdown = "# Database tables\n\nGenerated from NINA's migrations. Each group below is only there on a site with that component on, except `core`, which always is.\n";
    $app = (new class('docs') extends FeatureTestCase {})->createApplication();
    $app->make(\Illuminate\Contracts\Console\Kernel::class)->call('migrate', ['--force' => true]);
    $schema = $app['db']->connection()->getSchemaBuilder();

    foreach (glob($root.'/database/migrations/baseline/*.php') as $file) {
        preg_match('/_nina_(\w+)_tables\.php$/', $file, $component);
        $sources = file_get_contents($file).implode('', array_map('file_get_contents', glob($root.'/database/migrations/updates/'.$component[1].'/*.php')));
        $markdown .= "\n## {$component[1]}\n\n| Table | Columns |\n| --- | --- |\n";

        // Every table's name is written out in the migrations of the component that creates it
        preg_match_all("/'(\w+)'/", $sources, $names);

        foreach (array_unique($names[1]) as $table) {
            if ($schema->hasTable($table) && ! isset($seen[$table])) {
                $seen[$table] = true;
                $markdown .= "| `$table` | ".implode(', ', $schema->getColumnListing($table))." |\n";
            }
        }
    }

    return $markdown;
}

function viewsPage(string $root): string
{
    $markdown = "# Views\n\nGenerated from the package. Copy any of them into a site with `php artisan nina:view NAME`.\n";
    $groups = [];

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/resources/views', FilesystemIterator::SKIP_DOTS)) as $file) {
        if (str_ends_with($file->getFilename(), '.blade.php')) {
            $view = str_replace('/', '.', substr($file->getPathname(), strlen($root.'/resources/views/'), -strlen('.blade.php')));
            $groups[explode('.', $view)[0]][] = $view;
        }
    }

    ksort($groups);

    foreach ($groups as $group => $views) {
        sort($views);
        $markdown .= "\n## $group\n\n".implode("\n", array_map(fn ($view) => "- `$view`", $views))."\n";
    }

    return $markdown;
}

function configPage(string $root): string
{
    return "# Configuration file\n\nNINA's defaults, exactly as shipped. A site's `config/nina.php` only needs what it changes. See [Configuration](configuration.html).\n\n```php\n".file_get_contents($root.'/config/nina.php')."\n```\n";
}

function routesPage(): string
{
    $test = new class('docs') extends FeatureTestCase {};
    $app = $test->createApplication();
    $groups = [];

    foreach ($app['router']->getRoutes() as $route) {
        $group = $route->getAction('record_type') ?: 'general';
        $area = str_starts_with($route->uri(), 'admin') ? 'admin' : 'public';
        $middleware = array_diff(array_map(fn ($name) => is_string($name) ? explode(':', class_basename($name))[0] : '', $route->gatherMiddleware()), ['', 'web', 'SubstituteBindings', 'component', 'ThrottleRequests']);
        $groups[$group][$area][] = '| '.implode(', ', array_diff($route->methods(), ['HEAD'])).' | `/'.ltrim($route->uri(), '/').'` | '.($route->getName() ? '`'.$route->getName().'`' : '').' | '.implode(', ', $middleware).' |';
    }

    ksort($groups);
    $markdown = "# Routes\n\nGenerated with every component on. Those in a component's group only exist, or only do anything, when it is on. See [Routing](routing.html).\n";

    foreach ($groups as $group => $areas) {
        $markdown .= "\n## $group\n";

        foreach ($areas as $area => $rows) {
            $markdown .= "\n### ".ucfirst($area)."\n\n| Method | Address | Name | Middleware |\n| --- | --- | --- | --- |\n".implode("\n", $rows)."\n";
        }
    }

    return $markdown;
}

function slug(string $text): string
{
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(strip_tags(html_entity_decode($text)))), '-');
}

$generated = [
    'reference-routes' => routesPage(),
    'reference-config' => configPage($root),
    'reference-php' => phpReferencePage($root),
    'reference-tables' => tablesPage($root),
    'reference-views' => viewsPage($root),
];

$converter = new GithubFlavoredMarkdownConverter(['html_input' => 'allow', 'allow_unsafe_links' => false]);
$pages = [];

foreach (array_merge(...array_values(NAVIGATION)) as $name) {
    $source = $generated[$name] ?? file_get_contents(__DIR__.'/source/'.$name.'.md');
    $html = (string) $converter->convert($source);
    $toc = [];

    $html = preg_replace_callback('/<h([23])>(.*?)<\/h\1>/s', function ($match) use (&$toc) {
        $id = slug($match[2]);
        $toc[] = [(int) $match[1], strip_tags($match[2]), $id];

        return "<h{$match[1]} id=\"$id\">{$match[2]}<a class=\"anchor\" href=\"#$id\" aria-label=\"Link to this section\">#</a></h{$match[1]}>";
    }, $html);

    preg_match('/<h1>(.*?)<\/h1>/s', $html, $title);
    $pages[$name] = ['title' => strip_tags($title[1] ?? $name), 'html' => $html, 'toc' => $toc];
}

$order = array_keys($pages);
$template = file_get_contents(__DIR__.'/assets/page.html');
is_dir($output) || mkdir($output, 0775, true);
array_map('unlink', glob($output.'/*.html'));
$search = [];

foreach ($pages as $name => $page) {
    $sidebar = '';

    foreach (NAVIGATION as $section => $names) {
        $sidebar .= '<h2>'.$section."</h2>\n<ul>\n";

        foreach ($names as $entry) {
            $sidebar .= '<li><a href="'.$entry.'.html"'.($entry === $name ? ' aria-current="page"' : '').'>'.htmlspecialchars($pages[$entry]['title'])."</a></li>\n";
        }

        $sidebar .= "</ul>\n";
    }

    $links = array_map(fn ($item) => '<li class="level-'.$item[0].'"><a href="#'.$item[2].'">'.htmlspecialchars($item[1]).'</a></li>', $page['toc']);
    $position = array_search($name, $order);
    $previous = $order[$position - 1] ?? null;
    $next = $order[$position + 1] ?? null;
    $pager = ($previous ? '<a class="previous" href="'.$previous.'.html"><span>Previous</span>'.htmlspecialchars($pages[$previous]['title']).'</a>' : '<span></span>')
        .($next ? '<a class="next" href="'.$next.'.html"><span>Next</span>'.htmlspecialchars($pages[$next]['title']).'</a>' : '');

    file_put_contents($output.'/'.$name.'.html', strtr($template, [
        '{{heading}}' => $name === 'index' ? 'NINA Documentation' : htmlspecialchars($page['title']).' | NINA Documentation',
        '{{sidebar}}' => $sidebar,
        '{{toc}}' => $links ? '<h2>On this page</h2><ul>'.implode('', $links).'</ul>' : '',
        '{{content}}' => $page['html'],
        '{{pager}}' => $pager,
    ]));

    $search[] = ['p' => $name.'.html', 't' => $page['title'], 'h' => array_map(fn ($item) => [$item[1], $item[2]], $page['toc']), 'x' => mb_substr(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($page['html']))), 0, SEARCH_TEXT_LENGTH)];
}

copy(__DIR__.'/assets/docs.css', $output.'/docs.css');
copy(__DIR__.'/assets/docs.js', $output.'/docs.js');

// Taken by tests/browser/docs-screenshots.mjs
foreach (glob(__DIR__.'/assets/*.jpg') as $image) {
    copy($image, $output.'/'.basename($image));
}

// A script rather than JSON, as a page opened from a file cannot fetch one
file_put_contents($output.'/search-index.js', 'window.NINA_DOCS_SEARCH='.json_encode($search, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE).";\n");

echo count($pages)." pages built in $output\n";
