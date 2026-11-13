<?php

namespace MrJohnMain\Nina\Library;

use MrJohnMain\Nina\Models\LogCommand;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Git
{
    /**
     * SSH command used for read-only access to the Nina repository.
     *
     * Override NINA_GIT_SSH_KEY in the environment if the key is stored
     * somewhere other than the default deployment location.
     */
    public static function remoteSshEnvironment(): array
    {
        $key = getenv('NINA_GIT_SSH_KEY');
        $key = $key !== false && trim($key) !== ''
            ? trim($key)
            : (string) env('NINA_GIT_SSH_KEY', '/etc/ssh/nina_bitbucket');

        // PHP caches filesystem metadata. Clear it before checking a key that
        // may have been created or had its permissions changed since an
        // earlier filesystem check in this long-running Laravel process.
        clearstatcache(true, $key);

        if (!is_file($key) || !is_readable($key)) {
            throw new RuntimeException(sprintf(
                'The Nina updater SSH key is missing or unreadable: %s (file: %s, readable: %s)',
                $key,
                is_file($key) ? 'yes' : 'no',
                is_readable($key) ? 'yes' : 'no'
            ));
        }

        return [
            'GIT_SSH_COMMAND' => 'ssh -i ' . escapeshellarg($key)
                . ' -o IdentitiesOnly=yes'
                . ' -o UserKnownHostsFile=/etc/ssh/ssh_known_hosts'
                . ' -o StrictHostKeyChecking=yes',
        ];
    }

    /**
     * Environment shared with Composer's Git subprocesses.
     *
     * Composer reads repository URLs from composer.lock and may therefore
     * still invoke the legacy bitbucket.org hostname. Rewrite that hostname
     * for Git without modifying the host application's Composer files.
     */
    public static function composerEnvironment(?string $safeDirectory = null): array
    {
        $safeDirectory = $safeDirectory ? (realpath($safeDirectory) ?: $safeDirectory) : null;

        $environment = self::remoteSshEnvironment() + [
            'GIT_CONFIG_COUNT' => $safeDirectory ? '3' : '2',
            'GIT_CONFIG_KEY_0' => 'url.git@ssh.bitbucket.org:.insteadOf',
            'GIT_CONFIG_VALUE_0' => 'git@bitbucket.org:',
            'GIT_CONFIG_KEY_1' => 'url.git@ssh.bitbucket.org:.insteadOf',
            'GIT_CONFIG_VALUE_1' => 'ssh://git@bitbucket.org/',
        ];

        // Composer may install Nina from source. Git then refuses to operate
        // inside vendor/ when that checkout is owned by a different account
        // from the PHP process. Trust only this exact Nina package directory.
        if ($safeDirectory) {
            $environment['GIT_CONFIG_KEY_2'] = 'safe.directory';
            $environment['GIT_CONFIG_VALUE_2'] = $safeDirectory;
        }

        return $environment;
    }

    /**
     * Use the current Bitbucket SSH endpoint for Nina remote operations.
     */
    protected static function ninaRepositoryUrl(string $repository): string
    {
        return preg_replace(
            '/^git@bitbucket\.org:/i',
            'git@ssh.bitbucket.org:',
            $repository
        );
    }

    /**
     * Get tags from a remote repository without using the host site's
     * working tree. This is used by the Nina version manager.
     *
     * @return array<int, array{name:string, commit:string}>
     */
    public static function remoteTags(string $repository): array
    {
        $process = new Process([
            'git',
            'ls-remote',
            '--tags',
            '--refs',
            self::ninaRepositoryUrl($repository),
        ]);
        $process->setEnv(self::remoteSshEnvironment());
        $process->setTimeout(45);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new RuntimeException(trim($process->getErrorOutput() ?: $process->getOutput()) ?: 'Git could not contact the repository.');
        }

        $tags = [];
        foreach (preg_split('/\r?\n/', trim($process->getOutput())) as $line) {
            if (!$line || !preg_match('/^([a-f0-9]+)\s+refs\/tags\/(.+)$/i', trim($line), $matches)) {
                continue;
            }

            $tags[] = ['name' => $matches[2], 'commit' => $matches[1]];
        }

        return $tags;
    }

    /**
     * Resolve the committer date for a remote commit using a temporary bare
     * repository. No files in the host site's Git checkout are touched.
     */
    public static function remoteCommitDate(string $repository, string $reference): string
    {
        $directory = storage_path('framework/cache/nina-git-' . Str::uuid());
        File::ensureDirectoryExists(dirname($directory));
        $repository = self::ninaRepositoryUrl($repository);
        $sshEnvironment = self::remoteSshEnvironment();

        try {
            $init = new Process(['git', 'init', '--bare', $directory]);
            $init->setTimeout(30);
            $init->run();

            if (!$init->isSuccessful()) {
                throw new RuntimeException(trim($init->getErrorOutput() ?: $init->getOutput()) ?: 'Unable to initialise temporary Git repository.');
            }

            $fetch = new Process(['git', '-C', $directory, 'fetch', '--depth=1', '--no-tags', $repository, $reference]);
            $fetch->setEnv($sshEnvironment);
            $fetch->setTimeout(90);
            $fetch->run();

            if (!$fetch->isSuccessful()) {
                throw new RuntimeException(trim($fetch->getErrorOutput() ?: $fetch->getOutput()) ?: 'Unable to fetch the requested Nina commit.');
            }

            $log = new Process(['git', '-C', $directory, 'log', '-1', '--format=%cI', 'FETCH_HEAD']);
            $log->setTimeout(30);
            $log->run();

            if (!$log->isSuccessful() || !trim($log->getOutput())) {
                throw new RuntimeException('The commit date could not be read from the Nina repository.');
            }

            return trim($log->getOutput());
        } finally {
            File::deleteDirectory($directory);
        }
    }

    /*
     * Get branches
     * @return \Collection
     */
    public static function branches() {
        if(self::command('git branch', $response)) {
            return $response;
        }

        return false;
    }

    /*
     * Get tags
     * @return \Collection
     */
    public static function tags() {
        if(self::command('git tag', $response)) {
            return $response;
        }

        return false;
    }

    /*
     * Create tag
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function tag($identifier) {
        if(self::command('git tag ' . $identifier, $response)) {
            return self::push($identifier);
        }

        return false;
    }

    /*
     * Get current tag
     * @return string|false
     */
    public static function current() {
        $cmd = 'git describe --exact-match --tags 2>&1 || git rev-parse --short HEAD';

        if(self::command($cmd, $response)) {
            return $response[0];
        }

        return false;
    }

    /*
     * Push to branch
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function commit($message) {
        if(self::command('git add app config public resources composer.lock package-lock.json .gitignore')) {
            return self::command('git commit -m ' . $message, $response);
        }
    }

    /*
     * Push to branch
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function push($identifier) {
        return self::command('git push origin ' . $identifier, $response);
    }

    /*
     * Push to branch
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function pushModule($identifier) {
        return self::command('git push origin ' . $identifier, $response);
    }

    /*
     * Pull from branch
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function pull($identifier) {
        return self::command('git pull origin ' . $identifier, $response);
    }

    /*
     * Checkout branch or tag
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function checkout($identifier) {
        return self::command('git checkout ' . $identifier, $response);
    }

    /*
     * Remote Update
     * @return boolean
     */
    public static function remoteUpdate() {
        return self::command('git remote update', $response);
    }

    /*
     * Release
     * @param string $identifier Identifier
     * @return boolean
     */
    public static function update(string $identifier) {

        if(self::checkout($identifier)) {
            self::command('npm i -y');
            self::command('composer install -y');
            self::command('php artisan migrate -y');

            return true;
        }

        return false;
    }

    /*
     * Execute command
     * @param string $command Command
     * @param \Collection [&$response=null] Response
     * @return boolean
     */
    protected static function command(string $command, &$response = null) {
        $full_command = 'cd ' . base_path() . ' && ' . $command;

        $response = null;
        $code = null;
        $success = false;
        try {
            ob_start();
            system($full_command, $code);
            $raw_response = trim(ob_get_contents());
            ob_end_clean();

            $response = \Str::of($raw_response)->split('/[\r\n]/')->filter();
            $success = true;
        }
        catch(\Throwable $e) {
        }

        LogCommand::log($command, $raw_response, $code, $success);

        return $success;
    }
}
