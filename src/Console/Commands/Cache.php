<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;

class Cache extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $signature = 'cache:run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run all recaching actions';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        foreach (\MrJohnMain\Nina\Models\Category::get() as $category) {
            \MrJohnMain\Nina\Helpers\Cache::category($category);
            echo $category->name . "\n";
        }
    }
}