<?php

namespace MrJohnMain\Nina\Jobs\Cache;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class PublishDate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $publish_date;

    /**
     * Create a new job instance.
     * @param \MrJohnMain\Nina\Models\PublishDate $publish_date Publish date
     * @return void
     */
    public function __construct(\MrJohnMain\Nina\Models\PublishDate $publish_date)
    {
        $this->connection = config('queue.cache');

        $this->publish_date = $publish_date;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->publish_date->cache();
    }
}
