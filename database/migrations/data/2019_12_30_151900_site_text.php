<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SiteText extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        App\Text::create([
            'reference' => 'home',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'design-index',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'design-show',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'design-import',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'design-limit',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'faq-index',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'gallery-index',
            'content' => 'These designs have all been shared by other users.',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'help-index',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'help-show',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'help-create',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'verify-email',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'login',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'register',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'password-set',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'password-reset',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'password-email',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'password-email',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'password-confirm',
            'content' => '',
            'active' => true
        ]);
        App\Text::create([
            'reference' => 'email-verify',
            'content' => '',
            'active' => true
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
