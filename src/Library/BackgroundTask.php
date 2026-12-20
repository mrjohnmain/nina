<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Slow work and its result, kept on disk where the web server and queue workers can both
 * reach it, since results can be whole files. Handlers are listed in nina.tasks.handlers.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class BackgroundTask
{
    public const PENDING = 'pending';
    public const FINISHED = 'finished';
    public const FAILED = 'failed';

    public string $id;

    protected array $state;

    protected function __construct(string $id, array $state)
    {
        $this->id = $id;
        $this->state = $state;
    }

    public static function create(string $type, int $user_id, array $options = []): self
    {
        $task = new self((string) Str::uuid(), ['type' => $type, 'user_id' => $user_id, 'options' => $options, 'status' => self::PENDING]);

        File::ensureDirectoryExists($task->directory(), 02770);
        chmod($task->directory(), 02770);

        $task->save();

        return $task;
    }

    public static function find(string $id): ?self
    {
        if(!Str::isUuid($id)) {
            return null;
        }

        $path = self::root() . '/' . $id . '/state.json';

        return is_file($path) ? new self($id, json_decode(file_get_contents($path), true)) : null;
    }

    public static function root(): string
    {
        return storage_path('app/nina-tasks');
    }

    public function directory(): string
    {
        return self::root() . '/' . $this->id;
    }

    public function get(string $key, $default = null)
    {
        return $this->state[$key] ?? $default;
    }

    public function isFinished(): bool
    {
        return $this->state['status'] !== self::PENDING;
    }

    public function finish(array $result): void
    {
        $this->state['status'] = self::FINISHED;
        $this->state['result'] = $result;
        $this->save();
    }

    public function fail(string $message): void
    {
        $this->state['status'] = self::FAILED;
        $this->state['result'] = ['redirect' => $this->state['options']['return_to'] ?? '/', 'error' => $message];
        $this->save();
    }

    public function delete(): void
    {
        File::deleteDirectory($this->directory());
    }

    /*
     * Written in one step, so that a page checking on this never reads half of it
     */
    protected function save(): void
    {
        $temporary = $this->directory() . '/state.' . Str::random(8);
        file_put_contents($temporary, json_encode($this->state, JSON_THROW_ON_ERROR));
        chmod($temporary, 0660);
        rename($temporary, $this->directory() . '/state.json');
    }
}
