<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Hash;
use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class InstallTest extends FeatureTestCase
{
    public function test_it_creates_the_first_administrator(): void
    {
        $this->artisan('nina:install', ['email' => 'first@example.invalid'])->assertExitCode(0);

        $this->assertTrue(User::where('email', 'first@example.invalid')->first()->isMega());
    }

    public function test_the_administrator_has_no_default_password(): void
    {
        $this->artisan('nina:install', ['email' => 'first@example.invalid'])->assertExitCode(0);

        $this->assertFalse(Hash::check('qwerty', User::where('email', 'first@example.invalid')->first()->password));
    }

    public function test_it_adds_default_text(): void
    {
        $this->artisan('nina:install', ['email' => 'first@example.invalid'])->assertExitCode(0);

        $this->assertGreaterThan(0, \MrJohnMain\Nina\Models\Text::count());
    }

    public function test_it_will_not_replace_an_existing_administrator(): void
    {
        $this->user(['email' => 'first@example.invalid']);

        $this->artisan('nina:install', ['email' => 'first@example.invalid'])->assertExitCode(1);
    }
}
