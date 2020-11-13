<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DefaultText extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Auth Login',
            'reference' => 'auth-login',
            'content' => 'Login to the site',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Auth Password Confirmation',
            'reference' => 'auth-password-confirm',
            'content' => 'Confirm your password',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Auth Password Reset',
            'reference' => 'auth-password-reset',
            'content' => 'Set a new password',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Auth Password Email',
            'reference' => 'auth-password-email',
            'content' => 'Request a password reset',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Auth Password Set',
            'reference' => 'auth-password-set',
            'content' => 'Set your password',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Auth Register',
            'reference' => 'auth-register',
            'content' => 'Register with the site',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Auth Verify',
            'reference' => 'auth-verify',
            'content' => 'Verify your email address',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Basket Listing',
            'reference' => 'basket-index',
            'content' => 'Your shopping basket',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Calendar Listing',
            'reference' => 'calendar-index',
            'content' => 'Your calendars',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Calendar Listing',
            'reference' => 'calendar-index',
            'content' => 'Your calendars',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Basket Listing',
            'reference' => 'basket-index',
            'content' => 'Your shopping basket',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'FAQ Listing',
            'reference' => 'faq-index',
            'content' => 'Frequently asked questions',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Help Ticket',
            'reference' => 'help-create',
            'content' => 'Submit a new help request',
            'active' => true
        ]);

        MrJohnMain\Nina\Models\Text::create([
            'name' => 'Help Listing',
            'reference' => 'help-index',
            'content' => 'Your help tickets',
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
