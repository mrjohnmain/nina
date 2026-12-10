<?php

namespace MrJohnMain\Nina\Tests\Unit\Library;

use MrJohnMain\Nina\Library\Git;
use MrJohnMain\Nina\Tests\TestCase;

class GitTest extends TestCase
{
    private ?string $previousKey = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previousKey = getenv('NINA_GIT_SSH_KEY') ?: null;
    }

    protected function tearDown(): void
    {
        if ($this->previousKey === null) {
            putenv('NINA_GIT_SSH_KEY');
            unset($_ENV['NINA_GIT_SSH_KEY'], $_SERVER['NINA_GIT_SSH_KEY']);
        } else {
            putenv('NINA_GIT_SSH_KEY='.$this->previousKey);
            $_ENV['NINA_GIT_SSH_KEY'] = $this->previousKey;
            $_SERVER['NINA_GIT_SSH_KEY'] = $this->previousKey;
        }

        parent::tearDown();
    }

    public function test_composer_environment_uses_the_configured_nina_ssh_key_and_bitbucket_host_rewrite(): void
    {
        $key = tempnam(sys_get_temp_dir(), 'nina-ssh-key-');
        file_put_contents($key, 'test-key-placeholder');
        putenv('NINA_GIT_SSH_KEY='.$key);
        $_ENV['NINA_GIT_SSH_KEY'] = $key;
        $_SERVER['NINA_GIT_SSH_KEY'] = $key;

        try {
            $environment = Git::composerEnvironment('/tmp/nina-vendor-package');

            $this->assertStringContainsString(escapeshellarg($key), $environment['GIT_SSH_COMMAND']);
            $this->assertSame('3', $environment['GIT_CONFIG_COUNT']);
            $this->assertSame('url.git@ssh.bitbucket.org:.insteadOf', $environment['GIT_CONFIG_KEY_0']);
            $this->assertSame('git@bitbucket.org:', $environment['GIT_CONFIG_VALUE_0']);
            $this->assertSame('url.git@ssh.bitbucket.org:.insteadOf', $environment['GIT_CONFIG_KEY_1']);
            $this->assertSame('ssh://git@bitbucket.org/', $environment['GIT_CONFIG_VALUE_1']);
            $this->assertSame('safe.directory', $environment['GIT_CONFIG_KEY_2']);
            $this->assertSame('/tmp/nina-vendor-package', $environment['GIT_CONFIG_VALUE_2']);
        } finally {
            @unlink($key);
        }
    }

    public function test_composer_environment_fails_clearly_when_the_ssh_key_is_unavailable(): void
    {
        putenv('NINA_GIT_SSH_KEY=/nina-tests/missing-key');
        $_ENV['NINA_GIT_SSH_KEY'] = '/nina-tests/missing-key';
        $_SERVER['NINA_GIT_SSH_KEY'] = '/nina-tests/missing-key';

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('missing or unreadable');

        Git::composerEnvironment();
    }
}
