<?php

namespace MrJohnMain\Nina\Jobs\Cache;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class Category implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $category;

    /**
     * Create a new job instance.
     * @param \MrJohnMain\Nina\Models\Category $category Category
     * @return void
     */
    public function __construct(\MrJohnMain\Nina\Models\Category $category)
    {
        $this->queue = config('nina.queue.cache');
        $this->category = $category;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->category->cache();
    }
}
