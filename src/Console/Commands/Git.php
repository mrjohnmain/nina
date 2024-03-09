<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;

class Git extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $signature = 'git:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the command';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        // modify this to your own needs
        echo \MrJohnMain\Nina\Library\Git::current();
    }
}