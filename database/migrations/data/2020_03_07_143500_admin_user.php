<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AdminUser extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        MrJohnMain\Nina\Models\User::create([
            'name' => 'John Main',
            'email' => 'john@thedaddy.org',
            'email_verified_at' => now(),
            'password' => \Hash::make('qwerty'),
            'active' => true,
            'admin' => true
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
