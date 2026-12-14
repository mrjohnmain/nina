<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\File;
use PHPUnit\Framework\TestCase;

class UpgradeScriptTest extends TestCase
{
    private const STOCK_BOOTSTRAP = <<<'BOOTSTRAP'
        <?php
        $app = new Illuminate\Foundation\Application(
            $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
        );
        $app->singleton(
            Illuminate\Contracts\Http\Kernel::class,
            App\Http\Kernel::class
        );
        $app->singleton(
            Illuminate\Contracts\Console\Kernel::class,
            App\Console\Kernel::class
        );
        $app->singleton(
            Illuminate\Contracts\Debug\ExceptionHandler::class,
            App\Exceptions\Handler::class
        );
        return $app;
        BOOTSTRAP;

    private const STOCK_CHANNELS = <<<'CHANNELS'
        <?php
        Broadcast::channel('App.User.{id}', function ($user, $id) {
            return (int) $user->id === (int) $id;
        });
        CHANNELS;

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

        $this->run_script('--apply', '--code-only');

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

    public function test_it_finds_bootstrap_4_class_names(): void
    {
        file_put_contents($this->site.'/resources/views/page.blade.php', '<div class="form-group"><button class="close"></button></div>');

        $this->assertStringContainsString('btn-close for close', $this->run_script());
    }

    public function test_it_leaves_bootstrap_5_class_names_alone(): void
    {
        file_put_contents($this->site.'/resources/views/page.blade.php', '<div class="mb-3 ms-2 text-end"><button class="btn-close" data-bs-dismiss="modal"></button></div>');

        $this->assertStringNotContainsString('Bootstrap 4 name', $this->run_script());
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

        $this->run_script('--apply', '--code-only');

        $this->assertFileExists($this->site.'/config/mail.php');
    }

    public function test_a_clean_site_is_told_so(): void
    {
        file_put_contents($this->site.'/app/Thing.php', '<?php class Thing {}');

        $this->assertStringContainsString('Nothing needs changing by hand', $this->run_script());
    }

    public function test_it_keeps_a_changed_file_nina_also_supplies(): void
    {
        mkdir($this->site.'/config');
        file_put_contents($this->site.'/config/mail.php', "<?php return ['mine' => true];");

        $this->run_script('--apply', '--code-only');

        $this->assertFileExists($this->site.'/config/mail.php');
    }

    public function test_it_names_a_changed_file_it_kept(): void
    {
        mkdir($this->site.'/config');
        file_put_contents($this->site.'/config/mail.php', "<?php return ['mine' => true];");

        $this->assertStringContainsString('Kept', $this->run_script('--apply', '--code-only'));
    }

    public function test_it_replaces_a_stock_bootstrap(): void
    {
        mkdir($this->site.'/bootstrap');
        file_put_contents($this->site.'/bootstrap/app.php', self::STOCK_BOOTSTRAP);

        $this->run_script('--apply', '--code-only');

        $this->assertStringContainsString('Site::create', file_get_contents($this->site.'/bootstrap/app.php'));
    }

    public function test_it_keeps_a_changed_bootstrap(): void
    {
        mkdir($this->site.'/bootstrap');
        file_put_contents($this->site.'/bootstrap/app.php', '<?php return Application::configure()->create();');

        $this->assertStringContainsString('bootstrap/app.php was kept', $this->run_script('--apply', '--code-only'));
    }

    public function test_it_removes_webpacks_prefix_from_imports(): void
    {
        mkdir($this->site.'/resources/sass');
        file_put_contents($this->site.'/resources/sass/app.scss', "@import '~bootstrap/scss/bootstrap';");

        $this->run_script('--apply', '--code-only');

        $this->assertSame("@import 'bootstrap/scss/bootstrap';", file_get_contents($this->site.'/resources/sass/app.scss'));
    }

    public function test_it_removes_the_import_of_a_package_nothing_installs(): void
    {
        mkdir($this->site.'/resources/sass');
        mkdir($this->site.'/nina-config');
        file_put_contents($this->site.'/nina-config/package.json', '{"dependencies": {"bootstrap": "^5"}}');
        file_put_contents($this->site.'/resources/sass/app.scss', "@import '~bootstrap4-toggle/css/toggle.css';");

        $this->run_script('--apply', '--code-only');

        $this->assertStringStartsWith('// Removed by nina-upgrade', file_get_contents($this->site.'/resources/sass/app.scss'));
    }

    public function test_it_moves_a_layout_to_the_vite_bundle(): void
    {
        mkdir($this->site.'/resources/views/layouts');
        file_put_contents($this->site.'/resources/views/layouts/app.blade.php', "<head>\n    <link href=\"{{ asset('css/app.css') }}\" rel=\"stylesheet\">\n    <script src=\"{{ asset('js/app.js') }}\"></script>\n</head>\n");

        $this->run_script('--apply', '--code-only');

        $this->assertSame("<head>\n    @vite('resources/js/nina-app.js')\n</head>\n", file_get_contents($this->site.'/resources/views/layouts/app.blade.php'));
    }

    public function test_it_leaves_a_tag_for_a_file_it_cannot_find_a_source_for(): void
    {
        mkdir($this->site.'/resources/views/layouts');
        $layout = "<script src=\"{{ asset('js/hand-written.js') }}\"></script>\n";
        file_put_contents($this->site.'/resources/views/layouts/app.blade.php', $layout);

        $this->run_script('--apply', '--code-only');

        $this->assertSame($layout, file_get_contents($this->site.'/resources/views/layouts/app.blade.php'));
    }

    public function test_it_deletes_a_data_migration_with_the_well_known_password(): void
    {
        mkdir($this->site.'/database/migrations/data');
        file_put_contents($this->site.'/database/migrations/data/2020_03_07_143500_admin_user.php', "<?php \\Hash::make('qwerty');");

        $this->run_script('--apply', '--code-only');

        $this->assertFileDoesNotExist($this->site.'/database/migrations/data/2020_03_07_143500_admin_user.php');
    }

    public function test_it_keeps_a_sites_own_data_migration(): void
    {
        mkdir($this->site.'/database/migrations/data');
        file_put_contents($this->site.'/database/migrations/data/2020_01_01_000000_mine.php', '<?php // Mine');

        $this->run_script('--apply', '--code-only');

        $this->assertFileExists($this->site.'/database/migrations/data/2020_01_01_000000_mine.php');
    }

    public function test_it_clears_cached_provider_lists(): void
    {
        mkdir($this->site.'/bootstrap/cache', 0777, true);
        file_put_contents($this->site.'/bootstrap/cache/services.php', '<?php');

        $this->run_script('--apply', '--code-only');

        $this->assertFileDoesNotExist($this->site.'/bootstrap/cache/services.php');
    }

    public function test_it_deletes_a_stock_routes_file_nothing_loads(): void
    {
        mkdir($this->site.'/routes');
        file_put_contents($this->site.'/routes/channels.php', self::STOCK_CHANNELS);

        $this->run_script('--apply', '--code-only');

        $this->assertFileDoesNotExist($this->site.'/routes/channels.php');
    }

    public function test_it_keeps_a_stock_routes_file_something_still_loads(): void
    {
        mkdir($this->site.'/routes');
        mkdir($this->site.'/app/Providers', 0777, true);
        file_put_contents($this->site.'/routes/channels.php', self::STOCK_CHANNELS);
        file_put_contents($this->site.'/app/Providers/Mine.php', "<?php require base_path('routes/channels.php');");

        $this->run_script('--apply', '--code-only');

        $this->assertFileExists($this->site.'/routes/channels.php');
    }

    public function test_it_removes_links_to_retired_scripts(): void
    {
        symlink('nina-config/cu', $this->site.'/cu');

        $this->run_script('--apply', '--code-only');

        $this->assertFalse(is_link($this->site.'/cu'));
    }

    public function test_it_refuses_to_run_outside_a_site(): void
    {
        unlink($this->site.'/artisan');

        exec('php '.escapeshellarg(__DIR__.'/../../bin/nina-upgrade').' --path='.escapeshellarg($this->site).' 2>/dev/null', $output, $status);

        $this->assertSame(1, $status);
    }
}
