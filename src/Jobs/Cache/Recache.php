<?php

namespace MrJohnMain\Nina\Jobs\Cache;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUniqueUntilProcessing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Recalculate what a category, tag or publish date holds. Unique, because saving one
 * record can ask for the same collection several times.
 */
class Recache implements ShouldQueue, ShouldBeUniqueUntilProcessing
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public bool $deleteWhenMissingModels = true;

    public function __construct(public Model $model)
    {
        $this->onConnection(config('queue.cache'));
        $this->onQueue(config('queue.queues.cache'));
    }

    public function uniqueId(): string
    {
        return $this->model::class.':'.$this->model->getKey();
    }

    public function handle(): void
    {
        $this->model->cache();
    }
}
