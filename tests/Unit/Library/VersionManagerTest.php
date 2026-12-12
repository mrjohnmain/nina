<?php

namespace MrJohnMain\Nina\Tests\Unit\Library;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use MrJohnMain\Nina\Library\VersionManager;
use MrJohnMain\Nina\Tests\TestCase;
use RuntimeException;
use Symfony\Component\Process\Process;

class VersionManagerTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        parent::setUp();

        $this->root = sys_get_temp_dir().'/nina-version-tests-'.uniqid('', true);
        File::ensureDirectoryExists($this->root);
        $this->app->setBasePath($this->root);
        Cache::flush();

        // Force remote Git operations to fail immediately and deterministically.
        putenv('NINA_GIT_SSH_KEY=/nina-tests/no-such-ssh-key');
        $_ENV['NINA_GIT_SSH_KEY'] = '/nina-tests/no-such-ssh-key';
        $_SERVER['NINA_GIT_SSH_KEY'] = '/nina-tests/no-such-ssh-key';
    }

    protected function tearDown(): void
    {
        putenv('NINA_GIT_SSH_KEY');
        unset($_ENV['NINA_GIT_SSH_KEY'], $_SERVER['NINA_GIT_SSH_KEY']);
        File::deleteDirectory($this->root);
        parent::tearDown();
    }

    public function test_status_requires_a_composer_lockfile(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('composer.lock was not found');

        (new VersionManager())->status();
    }

    public function test_status_requires_nina_to_be_in_the_lockfile(): void
    {
        File::put(base_path('composer.lock'), json_encode(['packages' => []]));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('NINA is not present');

        (new VersionManager())->status();
    }

    public function test_status_reads_the_installed_package_and_caches_remote_failure_safely(): void
    {
        File::put(base_path('composer.lock'), json_encode([
            'packages' => [[
                'name' => 'mrjohnmain/nina',
                'version' => '1.0.2',
                'source' => [
                    'url' => 'git@ssh.bitbucket.org:mrjohnmain/nina.git',
                    'reference' => 'abc123def456',
                ],
                'time' => '2026-01-01T10:00:00+00:00',
            ]],
        ]));

        $manager = new VersionManager();
        $status = $manager->status();

        $this->assertSame('1.0.2', $status['version']);
        $this->assertSame('Tag: 1.0.2', $status['current_label']);
        $this->assertSame('abc123def456', $status['commit_short']);
        $this->assertIsArray($status['tags']);
        $this->assertNotNull($status['remote_error']);
        $this->assertSame($status, $manager->status());
    }

    public function test_refresh_status_rebuilds_the_cache(): void
    {
        File::put(base_path('composer.lock'), json_encode([
            'packages' => [[
                'name' => 'mrjohnmain/nina',
                'version' => '1.0.2',
                'source' => ['url' => 'git@ssh.bitbucket.org:mrjohnmain/nina.git'],
            ]],
        ]));

        $manager = new VersionManager();
        $this->assertSame('1.0.2', $manager->status()['version']);

        File::put(base_path('composer.lock'), json_encode([
            'packages' => [[
                'name' => 'mrjohnmain/nina',
                'version' => '1.0.3',
                'source' => ['url' => 'git@ssh.bitbucket.org:mrjohnmain/nina.git'],
            ]],
        ]));

        $this->assertSame('1.0.2', $manager->status()['version']);
        $this->assertSame('1.0.3', $manager->refreshStatus()['version']);
    }

    public function test_upgrade_rejects_a_tag_that_is_not_in_the_remote_release_list(): void
    {
        File::put(base_path('composer.lock'), json_encode([
            'packages' => [[
                'name' => 'mrjohnmain/nina',
                'version' => '1.0.2',
                'source' => ['url' => 'git@ssh.bitbucket.org:mrjohnmain/nina.git'],
            ]],
        ]));

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('That tag is no longer available');

        (new VersionManager())->upgrade('99.99.99');
    }

    public function test_status_warns_when_the_installed_nina_checkout_has_uncommitted_changes(): void
    {
        File::put(base_path('composer.lock'), json_encode([
            'packages' => [[
                'name' => 'mrjohnmain/nina',
                'version' => '1.0.2',
                'source' => ['url' => 'git@ssh.bitbucket.org:mrjohnmain/nina.git'],
            ]],
        ]));

        $packagePath = base_path('vendor/mrjohnmain/nina');
        File::ensureDirectoryExists($packagePath);
        File::put($packagePath.'/tracked.txt', 'original');

        $this->runGit($packagePath, ['init']);
        $this->runGit($packagePath, ['config', 'user.name', 'NINA tests']);
        $this->runGit($packagePath, ['config', 'user.email', 'nina-tests@example.invalid']);
        $this->runGit($packagePath, ['add', 'tracked.txt']);
        $this->runGit($packagePath, ['commit', '-m', 'Initial commit']);

        File::put($packagePath.'/tracked.txt', 'locally modified');

        $status = (new VersionManager())->refreshStatus();

        $this->assertTrue($status['local_changes']);
        $this->assertNull($status['local_changes_error']);
    }

    public function test_discard_local_package_changes_cleans_the_checkout_without_removing_nina(): void
    {
        $packagePath = base_path('vendor/mrjohnmain/nina');
        File::ensureDirectoryExists($packagePath);
        File::put($packagePath.'/tracked.txt', 'original');

        $this->runGit($packagePath, ['init']);
        $this->runGit($packagePath, ['config', 'user.name', 'NINA tests']);
        $this->runGit($packagePath, ['config', 'user.email', 'nina-tests@example.invalid']);
        $this->runGit($packagePath, ['add', 'tracked.txt']);
        $this->runGit($packagePath, ['commit', '-m', 'Initial commit']);
        File::put($packagePath.'/tracked.txt', 'locally modified');
        File::put($packagePath.'/untracked.txt', 'discard me');

        $manager = new VersionManager();
        $method = new \ReflectionMethod($manager, 'discardLocalPackageChanges');

        $this->assertTrue($method->invoke($manager));
        $this->assertDirectoryExists($packagePath);
        $this->assertSame('original', File::get($packagePath.'/tracked.txt'));
        $this->assertFileDoesNotExist($packagePath.'/untracked.txt');
        $this->assertDirectoryExists(base_path('vendor/mrjohnmain'));
    }

    private function runGit(string $directory, array $arguments): void
    {
        $process = new Process(array_merge(['git', '-C', $directory], $arguments));
        $process->run();

        $this->assertTrue(
            $process->isSuccessful(),
            trim($process->getErrorOutput() ?: $process->getOutput())
        );
    }


}
