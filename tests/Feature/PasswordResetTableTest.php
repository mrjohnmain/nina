<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Providers\AppServiceProvider;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class PasswordResetTableTest extends FeatureTestCase
{
    private function migration(): object
    {
        return require __DIR__.'/../../database/migrations/updates/2026_12_22_120000_password_reset_tokens.php';
    }

    public function test_a_token_can_be_made_for_someone(): void
    {
        $user = User::forceCreate(['name' => 'Reset', 'email' => 'reset@example.invalid', 'password' => 'x']);

        $token = app('auth.password.broker')->createToken($user);

        $this->assertTrue(app('auth.password.broker')->tokenExists($user, $token));
    }

    public function test_a_site_still_naming_the_old_table_uses_the_new_one(): void
    {
        config(['auth.passwords.users.table' => 'password_resets']);

        (new AppServiceProvider($this->app))->register();

        $this->assertSame('password_reset_tokens', config('auth.passwords.users.table'));
    }

    public function test_the_old_table_is_renamed_with_its_rows(): void
    {
        $this->migration()->down();
        DB::table('password_resets')->insert(['email' => 'kept@example.invalid', 'token' => 't']);

        $this->migration()->up();

        $this->assertFalse(Schema::hasTable('password_resets'));
        $this->assertSame(1, DB::table('password_reset_tokens')->where('email', 'kept@example.invalid')->count());
    }

    public function test_the_old_table_is_dropped_where_the_new_one_exists(): void
    {
        Schema::create('password_resets', fn ($table) => $table->string('email'));

        $this->migration()->up();

        $this->assertFalse(Schema::hasTable('password_resets'));
        $this->assertTrue(Schema::hasTable('password_reset_tokens'));
    }
}
