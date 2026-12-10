<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\File;
use PHPUnit\Framework\TestCase;

class UpgradeScriptTest extends TestCase
{
    private string $site;

    protected function setUp(): void
    {
        $this->site = sys_get_temp_dir().'/nina-upgrade-'.uniqid();
        mkdir($this->site.'/app', 0777, true);
        mkdir($this->site.'/resources/views', 0777, true);
        mkdir($this->site.'/database/migrations', 0777, true);
        touch($this->site.'/artisan');
    }

    protected function tearDown(): void
    {
        exec('rm -rf '.escapeshellarg($this->site));
    }

    private function run_script(string ...$arguments): string
    {
        exec('php '.escapeshellarg(__DIR__.'/../../bin/nina-upgrade').' --path='.escapeshellarg($this->site).' '.implode(' ', $arguments), $output);

        return implode("\n", $output);
    }

    public function test_a_check_changes_nothing(): void
    {
        file_put_contents($this->site.'/app/Thing.php', '<?php use MrJohnMain\Nina\Traits\Collatoral;');

        $this->run_script();

        $this->assertStringContainsString('Collatoral', file_get_contents($this->site.'/app/Thing.php'));
    }

    public function test_applying_renames_the_misspelling(): void
    {
        file_put_contents($this->site.'/app/Thing.php', '<?php use MrJohnMain\Nina\Traits\Collatoral;');

        $this->run_script('--apply');

        $this->assertStringContainsString('Traits\Collateral', file_get_contents($this->site.'/app/Thing.php'));
    }

    public function test_it_finds_get_links_to_logout(): void
    {
        file_put_contents($this->site.'/resources/views/nav.blade.php', "<a href=\"{{ route('logout') }}\">Out</a>");

        $this->assertStringContainsString('resources/views/nav.blade.php:1', $this->run_script());
    }

    public function test_it_finds_removed_jquery_plugins(): void
    {
        file_put_contents($this->site.'/resources/views/page.blade.php', "<script>$('#x').modal('show');</script>");

        $this->assertStringContainsString('getOrCreateInstance', $this->run_script());
    }

    public function test_it_finds_calendars_that_need_loading(): void
    {
        file_put_contents($this->site.'/resources/views/page.blade.php', 'var c = new Calendar(el, {});');

        $this->assertStringContainsString('window.nina.calendar()', $this->run_script());
    }

    public function test_it_finds_scripts_without_a_nonce(): void
    {
        file_put_contents($this->site.'/resources/views/page.blade.php', '<script>var a;</script>');

        $this->assertStringContainsString('need a nonce', $this->run_script());
    }

    public function test_it_finds_site_migrations_that_may_clash(): void
    {
        file_put_contents($this->site.'/database/migrations/2020_01_01_000000_mine.php', "<?php Schema::table('users', fn () => null);");

        $this->assertStringContainsString('2020_01_01_000000_mine.php', $this->run_script());
    }

    public function test_it_lists_what_nina_now_supplies(): void
    {
        mkdir($this->site.'/config');
        touch($this->site.'/config/mail.php');

        $this->assertStringContainsString('config/mail.php', $this->run_script());
    }

    public function test_it_deletes_nothing_it_lists(): void
    {
        mkdir($this->site.'/config');
        touch($this->site.'/config/mail.php');

        $this->run_script('--apply');

        $this->assertFileExists($this->site.'/config/mail.php');
    }

    public function test_a_clean_site_is_told_so(): void
    {
        file_put_contents($this->site.'/app/Thing.php', '<?php class Thing {}');

        $this->assertStringContainsString('Nothing needs changing by hand', $this->run_script());
    }

    public function test_it_refuses_to_run_outside_a_site(): void
    {
        unlink($this->site.'/artisan');

        exec('php '.escapeshellarg(__DIR__.'/../../bin/nina-upgrade').' --path='.escapeshellarg($this->site).' 2>/dev/null', $output, $status);

        $this->assertSame(1, $status);
    }
}
