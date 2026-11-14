<?php

namespace MrJohnMain\Nina\Library;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;
use Throwable;

/**
 * Reads the installed Nina version from Composer and upgrades it to a tagged
 * release. The host application's Git checkout is never modified.
 */
class VersionManager
{
    private const PACKAGE = 'mrjohnmain/nina';

    /**
     * Return the installed package version and the tags available upstream.
     */
    private const CACHE_KEY = 'nina.version-manager.status';

    /**
     * Return the cached version information, building it once if necessary.
     */
    public function status(): array
    {
        $status = Cache::rememberForever(self::CACHE_KEY, fn () => $this->buildStatus());

        // Local checkout state is deliberately checked on every page load
        // rather than being hidden in the long-lived remote-version cache.
        $status['local_changes'] = false;
        $status['local_changes_error'] = null;

        try {
            $status['local_changes'] = $this->hasUncommittedChanges();
        } catch (Throwable $exception) {
            $status['local_changes_error'] = $exception->getMessage();
            Log::warning('Unable to check the installed Nina checkout for local changes.', [
                'exception' => $exception,
            ]);
        }

        return $status;
    }

    /**
     * Rebuild the version information cache from composer.lock and Bitbucket.
     */
    public function refreshStatus(): array
    {
        Cache::forget(self::CACHE_KEY);

        return $this->status();
    }

    /**
     * Build the installed package details and available upstream releases.
     */
    private function buildStatus(): array
    {
        $lockPath = base_path('composer.lock');

        if (! File::exists($lockPath)) {
            throw new RuntimeException('composer.lock was not found in the application root.');
        }

        $lock = json_decode(File::get($lockPath), true, 512, JSON_THROW_ON_ERROR);
        $package = collect(array_merge($lock['packages'] ?? [], $lock['packages-dev'] ?? []))
            ->firstWhere('name', self::PACKAGE);

        if (! $package) {
            throw new RuntimeException('Nina is not present in composer.lock.');
        }

        $repository = $package['source']['url'] ?? null;

        if (! $repository) {
            throw new RuntimeException('The Nina repository URL could not be read from composer.lock.');
        }

        $version = $package['version'] ?? 'unknown';
        $commit = $package['source']['reference'] ?? null;
        $committedAt = $package['time'] ?? null;
        $tags = [];
        $remoteError = null;

        try {
            $tags = $this->remoteTags($repository);
        } catch (Throwable $exception) {
            $remoteError = $exception->getMessage();
            Log::warning('Unable to retrieve Nina release tags.', ['exception' => $exception]);
        }

        if ($commit) {
            try {
                $committedAt = Git::remoteCommitDate($repository, $commit);
            } catch (Throwable $exception) {
                Log::warning('Unable to retrieve the installed Nina commit date.', ['exception' => $exception]);
            }
        }

        $compatibleTags = array_values(array_filter($tags, fn (array $tag) => $tag['composer_compatible']));
        usort($compatibleTags, fn (array $a, array $b) => version_compare(
            $this->normaliseTag($b['name']),
            $this->normaliseTag($a['name'])
        ));

        $latest = $compatibleTags[0] ?? null;
        $currentTag = null;
        $isBranch = str_starts_with($version, 'dev-');

        if (! $isBranch) {
            foreach ($tags as $tag) {
                if ($this->normaliseTag($tag['name']) === $this->normaliseTag($version)) {
                    $currentTag = $tag['name'];
                    break;
                }
            }
        }

        $latestTagDate = null;
        $newerAvailable = $latest ? ($isBranch ? null : false) : null;

        if ($latest && $isBranch && $committedAt) {
            try {
                $latestTagDate = Git::remoteCommitDate($repository, 'refs/tags/'.$latest['name']);
                $newerAvailable = CarbonImmutable::parse($latestTagDate)
                    ->greaterThan(CarbonImmutable::parse($committedAt));
            } catch (Throwable $exception) {
                Log::warning('Unable to compare the latest Nina tag with the installed branch.', [
                    'tag' => $latest['name'],
                    'exception' => $exception,
                ]);
            }
        } elseif ($latest && ! $isBranch) {
            $newerAvailable = version_compare(
                $this->normaliseTag($latest['name']),
                $this->normaliseTag($version)
            ) > 0;
        }

        return [
            'version' => $version,
            'is_branch' => $isBranch,
            'current_label' => $isBranch ? 'Branch: '.substr($version, 4) : 'Tag: '.($currentTag ?? $version),
            'commit' => $commit,
            'commit_short' => $commit ? substr($commit, 0, 12) : null,
            'committed_at' => $committedAt,
            'committed_at_formatted' => $this->formatDate($committedAt),
            'tags' => $tags,
            'latest_tag' => $latest['name'] ?? null,
            'latest_tag_date' => $latestTagDate,
            'latest_tag_date_formatted' => $this->formatDate($latestTagDate),
            'newer_available' => $newerAvailable,
            'remote_error' => $remoteError,
        ];
    }

    /**
     * Check whether Composer's installed Nina source checkout has local changes.
     *
     * Distribution installs do not contain a .git directory and need no
     * special handling. The safe.directory setting is scoped to this exact
     * package path and does not change the host application's Git config.
     */
    private function hasUncommittedChanges(): bool
    {
        $packagePath = base_path('vendor/'.self::PACKAGE);

        if (! File::isDirectory($packagePath)) {
            return false;
        }

        if (! File::exists($packagePath.'/.git')) {
            return false;
        }

        $packagePath = realpath($packagePath) ?: $packagePath;
        $process = new Process([
            'git',
            '-C',
            $packagePath,
            'status',
            '--porcelain',
            '--untracked-files=all',
        ]);
        $process->setEnv([
            'GIT_CONFIG_COUNT' => '1',
            'GIT_CONFIG_KEY_0' => 'safe.directory',
            'GIT_CONFIG_VALUE_0' => $packagePath,
        ]);
        $process->setTimeout(30);
        $process->run();

        if (! $process->isSuccessful()) {
            $detail = trim($process->getErrorOutput() ?: $process->getOutput());
            throw new RuntimeException(
                'Unable to inspect the installed Nina checkout for local changes.'
                .($detail !== '' ? ' '.$detail : '')
            );
        }

        return trim($process->getOutput()) !== '';
    }

    /**
     * Remove only Nina's modified vendor checkout so Composer can install a
     * clean copy of the selected release. The host application's repository
     * and all other vendor packages are left untouched.
     */
    private function discardLocalPackageChanges(): bool
    {
        if (! $this->hasUncommittedChanges()) {
            return false;
        }

        $packagePath = base_path('vendor/'.self::PACKAGE);
        $packagePath = realpath($packagePath) ?: $packagePath;

        // Never remove the installed package directory. Cleaning only its
        // Git working tree allows Composer to update it in place without
        // deliberately leaving the application without Nina's code.
        $commands = [
            ['git', '-C', $packagePath, 'reset', '--hard', 'HEAD'],
            ['git', '-C', $packagePath, 'clean', '-fdx'],
        ];

        foreach ($commands as $command) {
            $process = new Process($command);
            $process->setTimeout(120);
            $process->run();

            if (! $process->isSuccessful()) {
                $detail = trim($process->getErrorOutput()."\n".$process->getOutput());
                throw new RuntimeException(
                    'Nina has local changes, but its checkout could not be cleaned safely. The installed package was left in place.'
                    .($detail !== '' ? ' '.$detail : '')
                );
            }
        }

        Log::warning('Discarded uncommitted changes in the installed Nina package before upgrading.', [
            'path' => $packagePath,
        ]);

        return true;
    }

    /**
     * Copy the installed package before Composer is allowed to replace it.
     * This is a recovery copy, not the live package directory.
     */
    private function backupInstalledPackage(): string
    {
        $packagePath = base_path('vendor/'.self::PACKAGE);

        if (! File::isDirectory($packagePath)) {
            throw new RuntimeException(
                'The installed Nina package directory is missing. The upgrade was stopped before changing Composer files.'
            );
        }

        $backupPath = storage_path('app/composer/nina-upgrade-backup-'.bin2hex(random_bytes(8)));
        File::ensureDirectoryExists(dirname($backupPath), 0775);

        if (! File::copyDirectory($packagePath, $backupPath)) {
            throw new RuntimeException(
                'The installed Nina package could not be backed up. The upgrade was stopped before Composer was run.'
            );
        }

        return $backupPath;
    }

    /**
     * Restore the previous installed package after a failed Composer update.
     * Only Nina's own vendor directory is touched.
     */
    private function restoreInstalledPackageBackup(?string $backupPath): string
    {
        if (! $backupPath) {
            return '';
        }

        if (! File::isDirectory($backupPath)) {
            return 'The recovery copy of the previous Nina package is unavailable: '.$backupPath;
        }

        $packagePath = base_path('vendor/'.self::PACKAGE);

        try {
            if (File::isDirectory($packagePath) && ! File::deleteDirectory($packagePath)) {
                throw new RuntimeException('The incomplete Nina package directory could not be removed.');
            }

            File::ensureDirectoryExists(dirname($packagePath), 0775);

            if (! File::copyDirectory($backupPath, $packagePath)) {
                throw new RuntimeException('The previous Nina package could not be copied back into vendor.');
            }

            File::deleteDirectory($backupPath);

            return '';
        } catch (Throwable $exception) {
            Log::critical('Unable to restore the previous Nina package after a failed upgrade.', [
                'package_path' => $packagePath,
                'backup_path' => $backupPath,
                'exception' => $exception,
            ]);

            return 'CRITICAL: the previous Nina package could not be restored automatically. Recovery copy: '.$backupPath.'. '.$exception->getMessage();
        }
    }

    /**
     * Upgrade the Composer dependency to an exact, remotely advertised tag.
     * Composer scripts are deliberately disabled; migrations and the site's
     * compile script are then run explicitly and in a predictable order.
     */
    public function upgrade(string $tag): string
    {
        // Keep files created during this web request group-writable. Restore
        // the PHP worker's original umask when the request shuts down.
        $previousUmask = umask(0002);
        register_shutdown_function(static function () use ($previousUmask): void {
            umask($previousUmask);
        });

        $status = $this->status();
        $selected = collect($status['tags'])->firstWhere('name', $tag);

        if (! $selected) {
            throw new RuntimeException('That tag is no longer available in the Nina repository. Refresh the page and try again.');
        }

        if (! $selected['composer_compatible']) {
            throw new RuntimeException('The selected tag is not a Composer-compatible semantic version.');
        }

        $composerJsonPath = base_path('composer.json');
        $composerLockPath = base_path('composer.lock');

        if (! File::exists($composerJsonPath) || ! File::exists($composerLockPath)) {
            throw new RuntimeException('The application Composer files could not be found.');
        }

        $originalJson = File::get($composerJsonPath);
        $originalLock = File::get($composerLockPath);
        $composer = trim((string) env('COMPOSER_BINARY', 'composer'));
        if ($composer === '') {
            $composer = 'composer';
        }

        $composerData = json_decode($originalJson, true, 512, JSON_THROW_ON_ERROR);
        $requireSection = isset($composerData['require'][self::PACKAGE]) ? 'require' : null;

        if (! $requireSection && isset($composerData['require-dev'][self::PACKAGE])) {
            $requireSection = 'require-dev';
        }

        if (! $requireSection) {
            throw new RuntimeException('Nina is not declared in the application composer.json require section.');
        }

        // Composer normalises a leading v on release tags (v1.2.3 -> 1.2.3).
        $composerData[$requireSection][self::PACKAGE] = $this->normaliseTag($tag);
        $encodedJson = json_encode($composerData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n";
        $temporaryJson = $composerJsonPath.'.nina-update.tmp';

        if (File::put($temporaryJson, $encodedJson) === false
            || ! @chmod($temporaryJson, 0664)
            || ! @rename($temporaryJson, $composerJsonPath)) {
            @unlink($temporaryJson);
            throw new RuntimeException("Unable to update composer.json. Check that the web-server account and deployment account share write access to the application files.");
        }

        $packageBackup = null;

        try {
            // Discard local edits only inside Nina's checkout, then keep a
            // separate recovery copy before Composer is allowed to replace it.
            $this->discardLocalPackageChanges();
            $packageBackup = $this->backupInstalledPackage();

            $update = $this->run([
                $composer,
                'update',
                self::PACKAGE,
                '--with-dependencies',
                '--no-interaction',
                '--no-progress',
                '--prefer-dist',
                '--no-scripts',
            ], 900, true);
        } catch (Throwable $exception) {
            $rollbackDetail = $this->restorePreviousComposerState($composer, $originalJson, $originalLock);
            $packageRestoreDetail = $this->restoreInstalledPackageBackup($packageBackup);
            throw new RuntimeException(
                'Composer could not complete the Nina update: '.$exception->getMessage().' '.$rollbackDetail.' '.$packageRestoreDetail,
                previous: $exception
            );
        }

        if (! $update->isSuccessful()) {
            $detail = $this->lastOutput($update);
            $detail .= ' '.$this->restorePreviousComposerState($composer, $originalJson, $originalLock);
            $detail .= ' '.$this->restoreInstalledPackageBackup($packageBackup);

            throw new RuntimeException('Composer could not install Nina '.$tag.'. '.$detail);
        }

        // Composer installed the new package successfully; the recovery copy
        // is no longer needed. Follow-up failures must leave this new package
        // installed rather than rolling it back or removing it.
        if ($packageBackup && File::isDirectory($packageBackup)) {
            File::deleteDirectory($packageBackup);
        }

        // Run follow-up tasks in order. Do not launch later tasks when an
        // earlier prerequisite failed.
        $problems = [];

        $clear = $this->run([$this->phpBinary(), 'artisan', 'optimize:clear'], 120);
        if (! $clear->isSuccessful()) {
            $problems[] = 'Clearing Laravel caches failed: '.$this->lastOutput($clear);
        }

        if ($problems === []) {
            $discovery = $this->run([$this->phpBinary(), 'artisan', 'package:discover', '--ansi'], 120);
            if (! $discovery->isSuccessful()) {
                $problems[] = 'Laravel package discovery failed: '.$this->lastOutput($discovery);
            }
        }

        if ($problems === []) {
            $migration = $this->run([$this->phpBinary(), 'artisan', 'migrate', '--force'], 600);
            if (! $migration->isSuccessful()) {
                $problems[] = 'Database migrations failed: '.$this->lastOutput($migration);
            }
        }

        if ($problems === []) {
            $compile = $this->run(['/bin/bash', base_path('compile')], 1200);
            if (! $compile->isSuccessful()) {
                $problems[] = 'The site compile script failed (check its reported stage): '.$this->lastOutput($compile);
            }
        }

        if ($problems !== []) {
            throw new RuntimeException(
                'Nina '.$tag.' was installed, but follow-up tasks need attention. '.implode(' ', $problems)
            );
        }

        // The Composer lockfile has changed; refresh the page data before
        // returning so the next visit reflects the newly installed release.
        $this->refreshStatus();

        return 'Nina has been upgraded to '.$tag.'. Database migrations and asset compilation completed successfully.';
    }


    /** Restore the original Composer files and reinstall the previous lockfile. */
    private function restorePreviousComposerState(string $composer, string $composerJson, string $composerLock): string
    {
        if (File::put(base_path('composer.json'), $composerJson) === false
            || File::put(base_path('composer.lock'), $composerLock) === false) {
            return 'Rollback could not restore composer.json and composer.lock; check application file permissions.';
        }

        $stage = 'starting Composer rollback';

        try {
            $rollback = $this->run([
                $composer,
                'install',
                '--no-interaction',
                '--no-progress',
                '--prefer-dist',
                '--no-scripts',
            ], 900, true);

            if (! $rollback->isSuccessful()) {
                return 'Rollback also failed: '.$this->lastOutput($rollback);
            }

            $stage = 'clearing Laravel caches after rollback';
            $clear = $this->run([$this->phpBinary(), 'artisan', 'optimize:clear'], 120);
            $stage = 'refreshing Laravel package discovery after rollback';
            $rediscover = $clear->isSuccessful()
                ? $this->run([$this->phpBinary(), 'artisan', 'package:discover', '--ansi'], 120)
                : null;

            $detail = '';
            if (! $clear->isSuccessful()) {
                $detail .= ' Clearing Laravel caches after rollback failed: '.$this->lastOutput($clear);
            } elseif ($rediscover && ! $rediscover->isSuccessful()) {
                $detail .= ' Refreshing Laravel package discovery after rollback failed: '.$this->lastOutput($rediscover);
            } else {
                $stage = 'rebuilding assets after rollback';
                $compile = $this->run(['/bin/bash', base_path('compile')], 1200);
                if (! $compile->isSuccessful()) {
                    $detail .= ' Rebuilding assets after rollback failed: '.$this->lastOutput($compile);
                }
            }

            return $detail;
        } catch (Throwable $exception) {
            Log::error('Nina version rollback failed.', [
                'stage' => $stage,
                'exception' => $exception,
            ]);

            return 'Rollback could not complete while '.$stage.': '.$exception->getMessage();
        }
    }

    /** @return array<int, array{name:string, commit:string, composer_compatible:bool}> */
    private function remoteTags(string $repository): array
    {
        $tags = array_map(function (array $tag) {
            $tag['composer_compatible'] = (bool) preg_match(
                '/^v?(?:0|[1-9]\d*)\.(?:0|[1-9]\d*)\.(?:0|[1-9]\d*)(?:-[0-9A-Za-z.-]+)?(?:\+[0-9A-Za-z.-]+)?$/',
                $tag['name']
            );

            return $tag;
        }, Git::remoteTags($repository));

        usort($tags, function (array $a, array $b) {
            if ($a['composer_compatible'] !== $b['composer_compatible']) {
                return $a['composer_compatible'] ? -1 : 1;
            }

            if ($a['composer_compatible']) {
                return version_compare($this->normaliseTag($b['name']), $this->normaliseTag($a['name']));
            }

            return strnatcasecmp($b['name'], $a['name']);
        });

        return $tags;
    }

    /**
     * Resolve the PHP CLI executable used for Artisan subprocesses.
     *
     * PHP_BINARY is normally populated, but some embedded PHP runtimes expose
     * an empty value. Falling back to PATH avoids constructing an empty
     * Symfony Process command during both upgrade and rollback.
     */
    private function phpBinary(): string
    {
        $binary = defined('PHP_BINARY') ? trim((string) PHP_BINARY) : '';

        if ($binary !== '' && is_file($binary) && is_executable($binary)) {
            return $binary;
        }

        return (new ExecutableFinder())->find('php') ?: 'php';
    }

    private function run(array $command, int $timeout, bool $composer = false): Process
    {
        // The web-server account may not have a Unix home directory. Composer
        // requires HOME/COMPOSER_HOME even when running non-interactively.
        $composerHome = storage_path('app/composer');
        File::ensureDirectoryExists($composerHome, 0755);

        if (! is_writable($composerHome)) {
            throw new RuntimeException('The Composer home directory is not writable: '.$composerHome);
        }

        if (! isset($command[0]) || ! is_string($command[0]) || trim($command[0]) === '') {
            throw new RuntimeException('Cannot start the subprocess because its executable name is empty. Check the PHP and Composer executable configuration.');
        }

        $environment = [
            'HOME' => $composerHome,
            'COMPOSER_HOME' => $composerHome,
        ];

        if ($composer) {
            $environment = array_merge(
                $environment,
                Git::composerEnvironment(base_path('vendor/'.self::PACKAGE))
            );
        }

        $process = new Process($command, base_path());
        $process->setEnv($environment);
        $process->setTimeout($timeout);

        // Preserve the shared group on files created by Composer, Artisan and
        // the asset compiler. Parent directories are prepared with setgid by
        // the Nina CLI permission preflight.
        $previousUmask = umask(0002);
        try {
            $process->run();
        } finally {
            umask($previousUmask);
        }

        return $process;
    }

    private function normaliseTag(string $tag): string
    {
        return preg_replace('/^v/i', '', $tag);
    }

    private function formatDate(?string $date): ?string
    {
        if (! $date) {
            return null;
        }

        try {
            return CarbonImmutable::parse($date)->format('j M Y, H:i T');
        } catch (Throwable) {
            return $date;
        }
    }

    private function lastOutput(Process $process): string
    {
        $stderr = trim($process->getErrorOutput());
        $stdout = trim($process->getOutput());
        // Append stderr last so the diagnostic tail retains the actual
        // compiler/copy error even when Vite's successful summary is at the
        // end of stdout.
        $output = trim(($stdout !== '' ? "STDOUT:\n".$stdout."\n" : '')
            .($stderr !== '' ? "STDERR:\n".$stderr : ''));

        if ($output === '') {
            return 'No command output was provided. Exit code: '.(string) $process->getExitCode();
        }

        Log::error('Nina upgrade subprocess failed.', [
            'command' => $process->getCommandLine(),
            'exit_code' => $process->getExitCode(),
            'stderr' => $stderr,
            'stdout' => $stdout,
        ]);

        $lines = array_values(array_filter(
            preg_split('/\r?\n/', strip_tags($output)),
            static fn ($line) => trim($line) !== ''
        ));

        $tail = implode(' | ', array_slice($lines, -25));

        return mb_strlen($tail) > 6000 ? mb_substr($tail, -6000) : $tail;
    }
}
