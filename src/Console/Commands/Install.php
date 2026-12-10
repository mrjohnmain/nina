<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use MrJohnMain\Nina\Helpers\User;

class Install extends Command
{
    private const PASSWORD_LENGTH = 24;

    private const TOP_LEVEL = 4;

    protected $signature = 'nina:install {email : The first administrator\'s email address} {--name=Administrator : Their name}';

    protected $description = 'Add default data and the first administrator to a new site';

    public function handle(): int
    {
        if ($this->call('migrate', ['--force' => true]) !== self::SUCCESS
            || $this->call('migrate', ['--path' => dirname(__DIR__, 3).'/database/migrations/data', '--realpath' => true, '--force' => true]) !== self::SUCCESS) {
            return self::FAILURE;
        }

        if (User::model()::where('email', $this->argument('email'))->exists()) {
            $this->error('That administrator already exists.');

            return self::FAILURE;
        }

        $password = Str::password(self::PASSWORD_LENGTH);

        User::model()::create([
            'name' => $this->option('name'),
            'email' => $this->argument('email'),
            'email_verified_at' => now(),
            'password' => Hash::make($password),
            'active' => true,
            'level' => self::TOP_LEVEL,
        ]);

        $this->info('Log in as '.$this->argument('email').' with this password, which is not shown again:');
        $this->line($password);

        return self::SUCCESS;
    }
}
