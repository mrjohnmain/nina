<?php

namespace MrJohnMain\Nina\Library;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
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
    public function status(): array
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
                $latestTagDate = $this->fetchTagCommitDate($repository, $latest['name']);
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
     * Upgrade the Composer dependency to an exact, remotely advertised tag.
     * Composer scripts are deliberately disabled; migrations and the site's
     * compile script are then run explicitly and in a predictable order.
     */
    public function upgrade(string $tag): string
    {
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
        $composer = env('COMPOSER_BINARY', 'composer');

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

        if (File::put($temporaryJson, $encodedJson) === false || ! @rename($temporaryJson, $composerJsonPath)) {
            @unlink($temporaryJson);
            throw new RuntimeException("Unable to update composer.json. Check the application file permissions.");
        }

        try {
            $update = $this->run([
                $composer,
                'update',
                self::PACKAGE,
                '--with-dependencies',
                '--no-interaction',
                '--no-progress',
                '--prefer-dist',
                '--no-scripts',
            ], 900);
        } catch (Throwable $exception) {
            $rollbackDetail = $this->restorePreviousComposerState($composer, $originalJson, $originalLock);
            throw new RuntimeException(
                'Composer could not complete the Nina update: '.$exception->getMessage().' '.$rollbackDetail,
                previous: $exception
            );
        }

        if (! $update->isSuccessful()) {
            $detail = $this->lastOutput($update);
            $detail .= ' '.$this->restorePreviousComposerState($composer, $originalJson, $originalLock);

            throw new RuntimeException('Composer could not install Nina '.$tag.'. '.$detail);
        }

        // Composer scripts are disabled above, so clear Laravel's compiled
        // caches and rebuild its package manifest explicitly.
        $clear = $this->run([PHP_BINARY, 'artisan', 'optimize:clear'], 120);
        $discovery = $clear->isSuccessful()
            ? $this->run([PHP_BINARY, 'artisan', 'package:discover', '--ansi'], 120)
            : null;
        $migration = $discovery && $discovery->isSuccessful()
            ? $this->run([PHP_BINARY, 'artisan', 'migrate', '--force'], 600)
            : null;
        $compile = $this->run(['/bin/bash', base_path('compile')], 1200);

        if (! $clear->isSuccessful() || ! $discovery || ! $discovery->isSuccessful() || ($migration && ! $migration->isSuccessful()) || ! $compile->isSuccessful()) {
            $problems = [];
            if (! $clear->isSuccessful()) {
                $problems[] = 'Clearing Laravel caches failed: '.$this->lastOutput($clear);
            }
            if ($discovery && ! $discovery->isSuccessful()) {
                $problems[] = 'Laravel package discovery failed: '.$this->lastOutput($discovery);
            }
            if ($migration && ! $migration->isSuccessful()) {
                $problems[] = 'Database migrations failed: '.$this->lastOutput($migration);
            }
            if (! $compile->isSuccessful()) {
                $problems[] = 'Asset compilation failed: '.$this->lastOutput($compile);
            }

            throw new RuntimeException('Nina '.$tag.' was installed, but follow-up tasks need attention. '.implode(' ', $problems));
        }

        return 'Nina has been upgraded to '.$tag.'. Database migrations and asset compilation completed successfully.';
    }


    /** Restore the original Composer files and reinstall the previous lockfile. */
    private function restorePreviousComposerState(string $composer, string $composerJson, string $composerLock): string
    {
        File::put(base_path('composer.json'), $composerJson);
        File::put(base_path('composer.lock'), $composerLock);

        try {
            $rollback = $this->run([
                $composer,
                'install',
                '--no-interaction',
                '--no-progress',
                '--prefer-dist',
                '--no-scripts',
            ], 900);

            if (! $rollback->isSuccessful()) {
                return 'Rollback also failed: '.$this->lastOutput($rollback);
            }

            $clear = $this->run([PHP_BINARY, 'artisan', 'optimize:clear'], 120);
            $rediscover = $clear->isSuccessful()
                ? $this->run([PHP_BINARY, 'artisan', 'package:discover', '--ansi'], 120)
                : null;
            $compile = $this->run(['/bin/bash', base_path('compile')], 1200);

            $detail = '';
            if (! $clear->isSuccessful()) {
                $detail .= ' Clearing Laravel caches after rollback failed: '.$this->lastOutput($clear);
            } elseif ($rediscover && ! $rediscover->isSuccessful()) {
                $detail .= ' Refreshing Laravel package discovery after rollback failed: '.$this->lastOutput($rediscover);
            }
            if (! $compile->isSuccessful()) {
                $detail .= ' Rebuilding assets after rollback failed: '.$this->lastOutput($compile);
            }

            return $detail;
        } catch (Throwable $exception) {
            return 'Rollback could not complete: '.$exception->getMessage();
        }
    }

    /** @return array<int, array{name:string, commit:string, composer_compatible:bool}> */
    private function remoteTags(string $repository): array
    {
        $process = $this->run(['git', 'ls-remote', '--tags', '--refs', $repository], 45);

        if (! $process->isSuccessful()) {
            throw new RuntimeException($this->lastOutput($process) ?: 'Git could not contact the Nina repository.');
        }

        $tags = [];
        foreach (preg_split('/\r?\n/', trim($process->getOutput())) as $line) {
            if (! $line || ! preg_match('/^([a-f0-9]+)\s+refs\/tags\/(.+)$/i', trim($line), $matches)) {
                continue;
            }

            $name = $matches[2];
            $tags[] = [
                'name' => $name,
                'commit' => $matches[1],
                'composer_compatible' => (bool) preg_match(
                    '/^v?(?:0|[1-9]\d*)\.(?:0|[1-9]\d*)\.(?:0|[1-9]\d*)(?:-[0-9A-Za-z.-]+)?(?:\+[0-9A-Za-z.-]+)?$/',
                    $name
                ),
            ];
        }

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

    private function fetchTagCommitDate(string $repository, string $tag): string
    {
        $directory = storage_path('framework/cache/nina-version-'.Str::uuid());
        File::ensureDirectoryExists(dirname($directory));

        try {
            $init = $this->run(['git', 'init', '--bare', $directory], 30);
            if (! $init->isSuccessful()) {
                throw new RuntimeException($this->lastOutput($init));
            }

            $fetch = $this->run([
                'git', '-C', $directory, 'fetch', '--depth=1', '--no-tags',
                $repository, 'refs/tags/'.$tag,
            ], 90);
            if (! $fetch->isSuccessful()) {
                throw new RuntimeException($this->lastOutput($fetch));
            }

            $log = $this->run(['git', '-C', $directory, 'log', '-1', '--format=%cI', 'FETCH_HEAD'], 30);
            if (! $log->isSuccessful() || ! trim($log->getOutput())) {
                throw new RuntimeException('The commit date for tag '.$tag.' could not be read.');
            }

            return trim($log->getOutput());
        } finally {
            File::deleteDirectory($directory);
        }
    }

    private function run(array $command, int $timeout): Process
    {
        $process = new Process($command, base_path());
        $process->setTimeout($timeout);
        $process->run();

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
        $output = trim($process->getErrorOutput()."\n".$process->getOutput());
        if ($output === '') {
            return 'No further command output was provided.';
        }

        $lines = preg_split('/\r?\n/', strip_tags($output));

        return implode(' | ', array_slice(array_filter($lines), -6));
    }
}
