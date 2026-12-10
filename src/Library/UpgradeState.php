<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Facades\File;

/**
 * What the upgrade job is doing, in a file rather than the cache, because the job
 * clears the cache, and the web account and deployment account must share it.
 */
class UpgradeState
{
    public const QUEUED = 'queued';
    public const RUNNING = 'running';
    public const SUCCEEDED = 'succeeded';
    public const FAILED = 'failed';
    public const INTERRUPTED = 'interrupted';
    public const EXPIRED = 'expired';

    private const QUEUED_LIFETIME_SECONDS = 3600;

    /** @var resource|null */
    private $lock = null;

    public function directory(): string
    {
        $directory = storage_path('app/nina-upgrade');
        File::ensureDirectoryExists($directory, 0775);

        return $directory;
    }

    /**
     * The current state, working out whether a job is really still alive.
     */
    public function current(): ?array
    {
        $path = $this->directory().'/state.json';
        $state = is_file($path) ? json_decode((string) file_get_contents($path), true) : null;

        if (! is_array($state)) {
            return null;
        }

        if ($state['status'] === self::RUNNING && ! $this->lockIsHeld()) {
            $state['status'] = self::INTERRUPTED;
        }

        if ($state['status'] === self::QUEUED && time() - $state['requested_at'] > self::QUEUED_LIFETIME_SECONDS) {
            $state['status'] = self::EXPIRED;
        }

        return $state;
    }

    public function isBusy(): bool
    {
        return in_array($this->current()['status'] ?? null, [self::QUEUED, self::RUNNING, self::INTERRUPTED]);
    }

    /**
     * Merge values into the state, atomically so a reader never sees half of it.
     */
    public function update(array $values): array
    {
        $path = $this->directory().'/state.json';
        $existing = is_file($path) ? json_decode((string) file_get_contents($path), true) : [];
        $state = array_merge(is_array($existing) ? $existing : [], $values, ['updated_at' => time()]);

        $temporary = $path.'.'.bin2hex(random_bytes(4));
        file_put_contents($temporary, json_encode($state, JSON_THROW_ON_ERROR));
        @chmod($temporary, 0664);
        rename($temporary, $path);

        return $state;
    }

    public function clear(): void
    {
        File::delete($this->directory().'/state.json');
    }

    /**
     * Take the job lock. The operating system releases it if the job dies, however
     * it dies, which is what makes an interrupted upgrade detectable.
     */
    public function acquireLock(): bool
    {
        $this->lock = fopen($this->directory().'/lock', 'c');

        if ($this->lock && flock($this->lock, LOCK_EX | LOCK_NB)) {
            return true;
        }

        $this->lock = null;

        return false;
    }

    public function releaseLock(): void
    {
        if ($this->lock) {
            flock($this->lock, LOCK_UN);
            fclose($this->lock);
            $this->lock = null;
        }
    }

    private function lockIsHeld(): bool
    {
        if ($this->lock) {
            return true;
        }

        $handle = fopen($this->directory().'/lock', 'c');

        if (! $handle) {
            return false;
        }

        $free = flock($handle, LOCK_EX | LOCK_NB);

        if ($free) {
            flock($handle, LOCK_UN);
        }

        fclose($handle);

        return ! $free;
    }
}
