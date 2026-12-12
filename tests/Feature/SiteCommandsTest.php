<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class SiteCommandsTest extends FeatureTestCase
{
    private string $environmentDirectory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->environmentDirectory = sys_get_temp_dir().'/nina-env-'.uniqid();
        mkdir($this->environmentDirectory);
        file_put_contents($this->environmentDirectory.'/.env', "APP_NAME=Test\nCOMPONENT_FAQ=false\n");
        $this->app->useEnvironmentPath($this->environmentDirectory);
        Process::fake();
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->environmentDirectory);
        File::deleteDirectory(resource_path('views/vendor/nina'));

        parent::tearDown();
    }

    private function environment(): string
    {
        return file_get_contents($this->environmentDirectory.'/.env');
    }

    public function test_enabling_a_component_replaces_its_setting(): void
    {
        $this->artisan('nina:component', ['name' => 'faq', '--enable' => true])->assertExitCode(0);

        $this->assertStringContainsString('COMPONENT_FAQ=true', $this->environment());
    }

    public function test_enabling_a_component_adds_a_missing_setting(): void
    {
        $this->artisan('nina:component', ['name' => 'post', '--enable' => true])->assertExitCode(0);

        $this->assertStringContainsString('COMPONENT_POST=true', $this->environment());
    }

    public function test_enabling_a_component_creates_its_tables(): void
    {
        $this->artisan('nina:component', ['name' => 'faq', '--enable' => true])->assertExitCode(0);

        Process::assertRan(fn ($process) => in_array('migrate', (array) $process->command));
    }

    public function test_disabling_a_component_leaves_its_tables_alone(): void
    {
        $this->artisan('nina:component', ['name' => 'faq', '--disable' => true])->assertExitCode(0);

        Process::assertDidntRun(fn ($process) => in_array('migrate', (array) $process->command));
    }

    public function test_an_unknown_component_is_refused(): void
    {
        $this->artisan('nina:component', ['name' => 'nonsense', '--enable' => true])->assertExitCode(1);
    }

    public function test_it_copies_a_view_where_it_replaces_ninas(): void
    {
        $this->artisan('nina:view', ['name' => 'post.show'])->assertExitCode(0);
        File::put(resource_path('views/vendor/nina/post/show.blade.php'), 'Mine');
        $this->app['view']->getFinder()->flush();
        $this->app['view']->getFinder()->prependNamespace('nina', resource_path('views/vendor/nina'));

        $this->assertSame(resource_path('views/vendor/nina/post/show.blade.php'), $this->app['view']->getFinder()->find('nina::post.show'));
    }

    public function test_it_will_not_replace_a_views_copy_unasked(): void
    {
        $this->artisan('nina:view', ['name' => 'post.show'])->assertExitCode(0);

        $this->artisan('nina:view', ['name' => 'post.show'])->assertExitCode(1);
    }

    public function test_it_refuses_a_view_nina_does_not_have(): void
    {
        $this->artisan('nina:view', ['name' => 'not.a.view'])->assertExitCode(1);
    }

    public function test_it_will_not_copy_the_admin_area(): void
    {
        foreach (['admin.post.index', 'layouts.admin'] as $view) {
            $this->artisan('nina:view', ['name' => $view])->expectsOutputToContain('nina.json')->assertExitCode(1);
        }

        $this->artisan('nina:view', ['--list' => 'admin'])->doesntExpectOutputToContain('admin.');
    }

    public function test_it_lists_views(): void
    {
        $this->artisan('nina:view', ['--list' => 'layouts'])->expectsOutput('layouts.app')->assertExitCode(0);
    }

    public function test_the_doctor_reports_a_missing_build(): void
    {
        File::delete(public_path('build/manifest.json'));

        $this->artisan('nina:doctor')->expectsOutputToContain('Assets have not been built')->assertExitCode(1);
    }

    public function test_the_doctor_finds_the_well_known_password(): void
    {
        $this->user(['level' => 2, 'password' => bcrypt('qwerty')]);

        $this->artisan('nina:doctor')->expectsOutputToContain('have the password qwerty');
    }

    public function test_the_docs_command_says_where_they_are(): void
    {
        $this->artisan('nina:docs', ['--path' => true])->expectsOutputToContain('docs/site/index.html')->assertExitCode(0);
    }
}
