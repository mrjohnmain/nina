<?php

namespace MrJohnMain\Nina\Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Fails when the documentation no longer matches the code, or has been left unbuilt.
 */
class DocsTest extends TestCase
{
    private const ROOT = __DIR__.'/../..';

    private const SOURCE = self::ROOT.'/docs/source/';

    private const SITE = self::ROOT.'/docs/site/';

    private static function configKeys(): array
    {
        preg_match_all("/^    '([a-z-]+)' =>/m", file_get_contents(self::ROOT.'/config/nina.php'), $keys);

        return $keys[1];
    }

    public static function commands(): array
    {
        $commands = [];

        foreach (glob(self::ROOT.'/src/Console/Commands/*.php') as $file) {
            if (preg_match("/\\\$signature = '([\w:-]+)/", file_get_contents($file), $signature)) {
                $commands[$signature[1]] = [$signature[1]];
            }
        }

        return $commands;
    }

    #[DataProvider('commands')]
    public function test_every_command_is_documented(string $command): void
    {
        $this->assertStringContainsString($command, file_get_contents(self::SOURCE.'cli.md'));
    }

    public function test_every_script_is_documented(): void
    {
        $page = file_get_contents(self::SOURCE.'cli.md');

        foreach (glob(self::ROOT.'/bin/*') as $script) {
            $this->assertStringContainsString('### '.basename($script), $page);
        }
    }

    public function test_every_component_is_documented(): void
    {
        preg_match_all("/'(\w+)' => env\('COMPONENT_/", file_get_contents(self::ROOT.'/config/nina.php'), $components);
        $page = file_get_contents(self::SOURCE.'components.md');

        foreach ($components[1] as $component) {
            $this->assertStringContainsString("## $component\n", $page);
        }
    }

    public function test_every_setting_is_documented(): void
    {
        $page = file_get_contents(self::SOURCE.'configuration.md');

        foreach (self::configKeys() as $key) {
            $this->assertStringContainsString('`'.$key, $page, "nina.$key is not documented");
        }
    }

    public function test_every_link_leads_somewhere(): void
    {
        $missing = [];

        foreach (glob(self::SITE.'*.html') as $page) {
            preg_match_all('/href="([\w-]+\.html)?(?:#([\w-]+))?"/', file_get_contents($page), $links, PREG_SET_ORDER);

            foreach ($links as $link) {
                $target = ($link[1] ?? '') ?: basename($page);
                $contents = is_file(self::SITE.$target) ? file_get_contents(self::SITE.$target) : null;

                if ($contents === null || (isset($link[2]) && $link[2] !== '' && ! str_contains($contents, 'id="'.$link[2].'"') && $link[2] !== 'content')) {
                    $missing[] = basename($page).' -> '.$link[0];
                }
            }
        }

        $this->assertSame([], array_values(array_unique($missing)));
    }

    public function test_the_built_site_is_up_to_date(): void
    {
        $built = sys_get_temp_dir().'/nina-docs-'.uniqid();
        exec('php '.escapeshellarg(self::ROOT.'/docs/build.php').' '.escapeshellarg($built));
        $stale = [];

        foreach (glob($built.'/*') as $file) {
            if (@file_get_contents(self::SITE.basename($file)) !== file_get_contents($file)) {
                $stale[] = basename($file);
            }
        }

        exec('rm -rf '.escapeshellarg($built));

        $this->assertSame([], $stale, 'Run composer docs to rebuild the documentation');
    }
}
