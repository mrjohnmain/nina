<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use MrJohnMain\Nina\Library\UpgradeState;
use MrJohnMain\Nina\Library\VersionManager;
use MrJohnMain\Nina\Tests\FeatureTestCase;
use Symfony\Component\Process\Process;

class UpgradeTest extends FeatureTestCase
{
    private const TAG = '2.0.0';

    private RecordingVersionManager $versions;

    protected function setUp(): void
    {
        parent::setUp();

        File::put(base_path('composer.json'), json_encode(['require' => ['mrjohnmain/nina' => 'dev-master']]));
        File::put(base_path('composer.lock'), json_encode(['packages' => [['name' => 'mrjohnmain/nina', 'version' => 'dev-master', 'source' => ['url' => 'git@example.invalid:nina.git']]]]));
        File::ensureDirectoryExists(base_path('vendor/mrjohnmain/nina'));
        File::put(base_path('vendor/mrjohnmain/nina/marker'), 'previous');
        File::deleteDirectory(storage_path('app/nina-upgrade'));

        Cache::forever('nina.version-manager.status', ['tags' => [['name' => self::TAG, 'composer_compatible' => true], ['name' => 'weird', 'composer_compatible' => false]]]);

        $this->versions = new RecordingVersionManager();
        $this->app->instance(VersionManager::class, $this->versions);
    }

    protected function tearDown(): void
    {
        $vendor = base_path('vendor/mrjohnmain');

        if (is_link($vendor.'/nina')) {
            unlink($vendor.'/nina');
        }

        File::deleteDirectory($vendor);
        File::delete([base_path('composer.json'), base_path('composer.lock')]);
        File::deleteDirectory(storage_path('app/nina-upgrade'));
        File::deleteDirectory(storage_path('app/composer'));

        parent::tearDown();
    }

    public function test_requesting_an_upgrade_queues_it_and_starts_the_job(): void
    {
        $this->versions->requestUpgrade(self::TAG, 1);

        $this->assertSame(UpgradeState::QUEUED, (new UpgradeState())->current()['status']);
        $this->assertTrue($this->versions->launched);
    }

    public function test_the_scheduled_runner_leaves_the_job_to_cron(): void
    {
        config(['nina.upgrade.runner' => VersionManager::RUNNER_SCHEDULED]);

        $this->versions->requestUpgrade(self::TAG, 1);

        $this->assertFalse($this->versions->launched);
    }

    public function test_a_second_request_is_refused_while_one_is_queued(): void
    {
        $this->versions->requestUpgrade(self::TAG, 1);

        $this->expectExceptionMessage('already queued');

        $this->versions->requestUpgrade(self::TAG, 1);
    }

    public function test_an_unknown_tag_is_refused(): void
    {
        $this->expectExceptionMessage('no longer available');

        $this->versions->requestUpgrade('9.9.9', 1);
    }

    public function test_a_tag_composer_cannot_use_is_refused(): void
    {
        $this->expectExceptionMessage('not a Composer-compatible');

        $this->versions->requestUpgrade('weird', 1);
    }

    public function test_a_symlinked_development_checkout_is_refused(): void
    {
        File::deleteDirectory(base_path('vendor/mrjohnmain/nina'));
        symlink(sys_get_temp_dir(), base_path('vendor/mrjohnmain/nina'));

        $this->expectExceptionMessage('symlink');

        $this->versions->upgrade(self::TAG);
    }

    public function test_steps_run_in_a_safe_order(): void
    {
        $this->versions->upgrade(self::TAG);

        $order = $this->versions->labels();

        $this->assertSame(['down', 'composer-update', 'optimize:clear', 'package:discover', 'nina:adopt-migrations', 'migrate', 'compile', 'up'], $order);
    }

    public function test_the_previous_version_is_backed_up_before_composer_runs(): void
    {
        $this->versions->beforeComposer = function () {
            $this->assertNotEmpty(glob(storage_path('app/composer/nina-upgrade-backup-*/marker')));
        };

        $this->versions->upgrade(self::TAG);
    }

    public function test_composer_requires_the_chosen_tag(): void
    {
        $this->versions->upgrade(self::TAG);

        $this->assertSame(self::TAG, json_decode(File::get(base_path('composer.json')), true)['require']['mrjohnmain/nina']);
    }

    public function test_a_failed_install_restores_composer_files_and_ends_maintenance(): void
    {
        $original = File::get(base_path('composer.json'));
        $this->versions->failing = 'composer-update';

        try {
            $this->versions->upgrade(self::TAG);
            $this->fail('The upgrade should have failed.');
        } catch (\RuntimeException) {
        }

        $this->assertSame($original, File::get(base_path('composer.json')));
        $this->assertSame('up', last($this->versions->labels()));
    }

    public function test_a_failed_migration_stops_later_steps_and_ends_maintenance(): void
    {
        $this->versions->failing = 'migrate';

        try {
            $this->versions->upgrade(self::TAG);
            $this->fail('The upgrade should have failed.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('follow-up tasks', $exception->getMessage());
        }

        $this->assertSame(['down', 'composer-update', 'optimize:clear', 'package:discover', 'nina:adopt-migrations', 'migrate', 'up'], $this->versions->labels());
    }

    public function test_a_job_that_died_is_reported_as_interrupted(): void
    {
        (new UpgradeState())->update(['status' => UpgradeState::RUNNING, 'tag' => self::TAG]);

        $this->assertSame(UpgradeState::INTERRUPTED, (new UpgradeState())->current()['status']);
    }

    public function test_a_job_holding_the_lock_is_reported_as_running(): void
    {
        $job = new UpgradeState();
        $job->acquireLock();
        $job->update(['status' => UpgradeState::RUNNING, 'tag' => self::TAG]);

        $this->assertSame(UpgradeState::RUNNING, (new UpgradeState())->current()['status']);

        $job->releaseLock();
    }

    public function test_a_queued_upgrade_nobody_picks_up_expires(): void
    {
        (new UpgradeState())->update(['status' => UpgradeState::QUEUED, 'tag' => self::TAG, 'requested_at' => time() - 7200]);

        $this->assertSame(UpgradeState::EXPIRED, (new UpgradeState())->current()['status']);
    }

    public function test_an_interrupted_upgrade_blocks_new_ones(): void
    {
        (new UpgradeState())->update(['status' => UpgradeState::RUNNING, 'tag' => self::TAG]);

        $this->expectExceptionMessage('needs recovering');

        $this->versions->requestUpgrade(self::TAG, 1);
    }

    public function test_recovery_undoes_a_job_killed_part_way(): void
    {
        // What a killed job leaves behind, since a real kill runs none of its clean-up
        $original = File::get(base_path('composer.json'));
        $recovery = storage_path('app/nina-upgrade');
        $backup = storage_path('app/composer/nina-upgrade-backup-test');
        File::ensureDirectoryExists($backup);
        File::put($backup.'/marker', 'previous');
        File::ensureDirectoryExists($recovery);
        File::put($recovery.'/recovery-composer.json', $original);
        File::put($recovery.'/recovery-composer.lock', File::get(base_path('composer.lock')));
        File::put($recovery.'/recovery-package-backup', $backup);
        File::put(base_path('composer.json'), '{"require":{"mrjohnmain/nina":"2.0.0"}}');
        File::put(base_path('vendor/mrjohnmain/nina/marker'), 'half-replaced');

        $this->versions->recover();

        $this->assertSame($original, File::get(base_path('composer.json')));
        $this->assertSame('previous', File::get(base_path('vendor/mrjohnmain/nina/marker')));
        $this->assertSame('up', last($this->versions->labels()));
    }

    public function test_recovery_with_nothing_to_undo_still_ends_maintenance(): void
    {
        $this->versions->recover();

        $this->assertSame(['up'], $this->versions->labels());
    }

    public function test_the_job_runs_a_queued_upgrade(): void
    {
        $this->versions->requestUpgrade(self::TAG, 1);

        $this->artisan('nina:upgrade', ['--pending' => true])->assertExitCode(0);

        $this->assertSame(UpgradeState::SUCCEEDED, (new UpgradeState())->current()['status']);
    }

    public function test_the_job_does_nothing_with_nothing_queued(): void
    {
        $this->artisan('nina:upgrade', ['--pending' => true])->assertExitCode(0);

        $this->assertSame([], $this->versions->labels());
    }

    public function test_the_job_refuses_to_run_alongside_another(): void
    {
        $other = new UpgradeState();
        $other->acquireLock();

        $this->artisan('nina:upgrade', ['--pending' => true])->assertExitCode(1);

        $other->releaseLock();
    }

    public function test_the_job_records_a_failure(): void
    {
        $this->versions->requestUpgrade(self::TAG, 1);
        $this->versions->failing = 'composer-update';

        $this->artisan('nina:upgrade', ['--pending' => true])->assertExitCode(1);

        $this->assertSame(UpgradeState::FAILED, (new UpgradeState())->current()['status']);
    }

    public function test_only_the_top_level_can_request_an_upgrade(): void
    {
        $this->actingAs($this->user(['level' => 3]))
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->post('/admin/version/release', ['tag' => self::TAG]);

        $this->assertNull((new UpgradeState())->current());
    }

    public function test_the_admin_page_queues_an_upgrade(): void
    {
        $this->actingAs($this->user(['level' => 4]))
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->postJson('/admin/version/release', ['tag' => self::TAG])
            ->assertOk();

        $this->assertSame(self::TAG, (new UpgradeState())->current()['tag']);
    }

    public function test_the_admin_page_reports_progress(): void
    {
        (new UpgradeState())->update(['status' => UpgradeState::SUCCEEDED, 'tag' => self::TAG]);

        $this->actingAs($this->user(['level' => 4]))
            ->getJson('/admin/version/status')
            ->assertOk()
            ->assertJsonPath('status', UpgradeState::SUCCEEDED);
    }

    public function test_the_release_page_renders_each_state(): void
    {
        $this->actingAs($this->user(['level' => 4]));

        foreach ([UpgradeState::RUNNING, UpgradeState::SUCCEEDED, UpgradeState::FAILED, UpgradeState::QUEUED] as $status) {
            (new UpgradeState())->update(['status' => $status, 'tag' => self::TAG, 'message' => 'A message', 'requested_at' => time()]);

            Cache::forever('nina.version-manager.status', [
                'tags' => [['name' => self::TAG, 'composer_compatible' => true]], 'remote_error' => null, 'newer_available' => true,
                'latest_tag' => self::TAG, 'latest_tag_date_formatted' => null, 'current_label' => 'dev-master',
                'committed_at_formatted' => null, 'commit_short' => null, 'is_branch' => true,
            ]);

            $this->get('/admin/version/release')->assertOk();
        }
    }
}

/** Records the commands an upgrade would run, without running any of them. */
class RecordingVersionManager extends VersionManager
{
    public array $commands = [];
    public bool $launched = false;
    public ?string $failing = null;
    public ?\Closure $beforeComposer = null;

    protected function launchJob(string $logPath): void
    {
        $this->launched = true;
    }

    protected function run(array $command, int $timeout, bool $composer = false): Process
    {
        $label = $this->label($command);
        $this->commands[] = $label;

        if ($label === 'composer-update' && $this->beforeComposer) {
            ($this->beforeComposer)();
        }

        $process = new Process([$label === $this->failing ? 'false' : 'true']);
        $process->run();

        return $process;
    }

    public function labels(): array
    {
        return array_values(array_filter($this->commands, fn ($label) => $label !== 'composer-install'));
    }

    private function label(array $command): string
    {
        return match (true) {
            in_array('update', $command) => 'composer-update',
            in_array('install', $command) => 'composer-install',
            str_ends_with(end($command), 'compile') => 'compile',
            default => $command[2],
        };
    }
}
