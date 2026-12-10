<?php

namespace MrJohnMain\Nina\Tests\Feature;

use MrJohnMain\Nina\Library\Health;
use MrJohnMain\Nina\Library\Table;
use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class SiteFoundationTest extends FeatureTestCase
{
    protected function tearDown(): void
    {
        Health::flush();

        parent::tearDown();
    }

    public function test_health_reports_ok(): void
    {
        $this->get('/health')->assertOk()->assertJsonPath('ok', true);
    }

    public function test_a_failing_check_makes_health_fail(): void
    {
        Health::check('broken', fn () => throw new \RuntimeException('No'));

        $this->withoutExceptionHandling()->get('/health')->assertStatus(503)->assertJsonPath('broken', false);
    }

    public function test_health_answers_without_a_session(): void
    {
        $this->assertNotContains('web', app('router')->getRoutes()->getByName('health')->middleware());
    }

    public function test_creating_a_user_model_runs_no_queries(): void
    {
        \Illuminate\Support\Facades\DB::enableQueryLog();
        \Illuminate\Support\Facades\DB::flushQueryLog();

        new User();

        $this->assertSame([], \Illuminate\Support\Facades\DB::getQueryLog());
    }

    public function test_the_first_column_of_a_table_counts(): void
    {
        $this->assertTrue((bool) Table::hasColumn(new User(), 'id'));
    }

    public function test_changing_an_email_needs_confirming_again_on_a_site_using_verification(): void
    {
        \Illuminate\Support\Facades\Notification::fake();
        $user = HostVerifiedUser::find($this->user()->id);
        $user->markEmailAsVerified();

        $user->update(['email' => 'changed@example.invalid']);

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_a_plan_limit_can_be_read(): void
    {
        config(['nina.plans.free' => ['limits' => ['things' => 3]]]);

        $this->assertSame(3, $this->user()->limit('things'));
    }

    public function test_an_admin_can_give_someone_a_different_limit(): void
    {
        config(['nina.plans.free' => ['limits' => ['things' => 3]], 'nina.billing.limit-overrides' => ['things' => 'max_things']]);
        $user = $this->user();
        $user->setParameter('max_things', 9);

        $this->assertSame(9, $user->fresh()->limit('things'));
    }

    public function test_allowances_run_out(): void
    {
        config(['nina.plans.free' => ['limits' => ['things' => 1]]]);
        $user = $this->user();
        $user->reserveUsage('thing', 'things');

        $this->assertNull($user->reserveUsage('thing', 'things'));
    }

    public function test_closing_an_account_deletes_it(): void
    {
        $user = $this->user();

        $user->closeAccount();

        $this->assertNull(User::withTrashed()->find($user->id));
    }

    public function test_closing_needs_the_right_password(): void
    {
        $user = $this->user();

        $this->actingAs($user)->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)->delete('/account', ['password' => 'wrong']);

        $this->assertNotNull(User::find($user->id));
    }

    public function test_an_admin_cannot_close_their_account_from_the_site(): void
    {
        $user = $this->user(['level' => 2]);

        $this->actingAs($user)->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)->delete('/account', ['password' => 'correct-password']);

        $this->assertNotNull(User::find($user->id));
    }
}

class HostVerifiedUser extends User implements \Illuminate\Contracts\Auth\MustVerifyEmail
{
    protected $table = 'users';
}
