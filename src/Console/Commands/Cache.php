<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use MrJohnMain\Nina\Models\Category;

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
        foreach (Category::get() as $category) {
            \MrJohnMain\Nina\Helpers\Cache::category($category);
            $this->info($category->hierarchical_name);
        }
    }
}