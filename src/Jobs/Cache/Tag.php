<?php

namespace MrJohnMain\Nina\Jobs\Cache;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class Tag implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $tag;

    /**
     * Create a new job instance.
     * @param \MrJohnMain\Nina\Models\Tag $tag Tag
     * @return void
     */
    public function __construct(\MrJohnMain\Nina\Models\Tag $tag)
    {
        $this->connection = config('queue.cache');

        $this->tag = $tag;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->tag->cache();
    }
}
