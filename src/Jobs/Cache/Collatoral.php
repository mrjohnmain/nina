<?php

namespace MrJohnMain\Nina\Jobs\Cache;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class Collatoral implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $collatoral;

    /**
     * Create a new job instance.
     * @param \MrJohnMain\Nina\Models\Base $collatoral Record
     * @return void
     */
    public function __construct(\MrJohnMain\Nina\Models\Base $collatoral)
    {
        $this->queue = config('nina.queue.cache');
        $this->collatoral = $collatoral;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->collatoral->cache();
    }
}
