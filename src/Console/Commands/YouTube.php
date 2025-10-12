<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;

class YouTube extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $signature = 'youtube:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync a youtube channel for posts';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        \MrJohnMain\Nina\Library\YouTube::sync(true);
    }
}