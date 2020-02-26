<?php

namespace App\Jobs;

use App\Design;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class Render implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $design;

    /**
     * Create a new job instance.
     * @param string $number Number
     * @param \App\Notifications\SMS\Base $record Record
     * @return void
     */
    public function __construct(Design $design)
    {
        $this->queue = config('queue.name.render');
        $this->design = $design;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        ini_set('memory_limit', '2000M');
        ini_set('max_execution_time', 600);

        $this->design->uncommit();
        $this->design->commit();
    }
}
