<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Library\Erasure;
use MrJohnMain\Nina\Models\LogAccess;
use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Notifications\User\Password;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class HostUser extends User
{
    protected $table = 'users';

    public static bool $saved = false;

    protected static function booted(): void
    {
        static::saved(fn () => static::$saved = true);
    }
}

class FoundationsTest extends FeatureTestCase
{
    public function test_a_published_config_gains_new_defaults(): void
    {
        $this->assertSame(4000, config('nina.image.max-dimension'));
    }

    public function test_the_queue_config_has_its_own_publish_tag(): void
    {
        $paths = \Illuminate\Support\ServiceProvider::pathsToPublish(\MrJohnMain\Nina\Providers\AppServiceProvider::class, 'nina-queue');

        // Published paths are as the provider wrote them, with their ../ still in
        $this->assertSame([realpath(__DIR__.'/../../config/queue.php') => config_path('queue.php')], array_combine(array_map('realpath', array_keys($paths)), $paths));
    }

    public function test_the_published_queue_config_maps_each_sqs_connection_to_its_environment_queue(): void
    {
        [$env, $server] = [$_ENV, $_SERVER];

        // $_SERVER is read first, and a shell may already set the region there
        foreach ([
            'SQS_QUEUE_CACHE' => 'cache-jobs',
            'SQS_QUEUE_NOTIFICATION' => 'notification-jobs',
            'SQS_QUEUE_RENDER' => 'render-jobs',
            'AWS_DEFAULT_REGION' => 'eu-west-2',
        ] as $key => $value) {
            $_ENV[$key] = $_SERVER[$key] = $value;
        }

        try {
            $queue = require __DIR__.'/../../config/queue.php';

            $this->assertSame('cache-jobs', $queue['connections']['sqs-cache']['queue']);
            $this->assertSame('notification-jobs', $queue['connections']['sqs-notification']['queue']);
            $this->assertSame('render-jobs', $queue['connections']['sqs-render']['queue']);
            $this->assertSame('eu-west-2', $queue['connections']['sqs-render']['region']);
            $this->assertSame('background', $queue['connections']['background']['queue']);
        } finally {
            [$_ENV, $_SERVER] = [$env, $server];
        }
    }

    public function test_nina_queue_defaults_are_added_when_the_site_has_a_queue_config(): void
    {
        config(['queue' => [
            'default' => 'database',
            'connections' => [
                'database' => ['driver' => 'database', 'table' => 'site_jobs'],
                'background' => ['driver' => 'background'],
            ],
        ]]);

        (new \MrJohnMain\Nina\Providers\AppServiceProvider($this->app))->register();

        $this->assertSame('database', config('queue.default'));
        $this->assertSame('site_jobs', config('queue.connections.database.table'));
        $this->assertSame('background', config('queue.connections.background.driver'));
        $this->assertSame(env('QUEUE_CONNECTION_CACHE', 'sync'), config('queue.cache'));
        $this->assertSame(env('QUEUE_CONNECTION_NOTIFICATION', 'sync'), config('queue.notification'));
        $this->assertSame(env('QUEUE_CONNECTION_RENDER', 'sync'), config('queue.render'));
    }

    public function test_a_site_can_override_nina_queue_defaults(): void
    {
        config([
            'queue.cache' => 'site-cache',
            'queue.notification' => 'site-notifications',
            'queue.render' => 'site-render',
        ]);

        (new \MrJohnMain\Nina\Providers\AppServiceProvider($this->app))->register();

        $this->assertSame('site-cache', config('queue.cache'));
        $this->assertSame('site-notifications', config('queue.notification'));
        $this->assertSame('site-render', config('queue.render'));
    }

    public function test_a_published_config_keeps_its_own_values(): void
    {
        config(['nina' => ['image' => ['max-dimension' => 123]]]);
        (new \MrJohnMain\Nina\Providers\AppServiceProvider($this->app))->register();

        $this->assertSame(123, config('nina.image.max-dimension'));
    }

    public function test_a_published_config_keeps_defaults_nested_beside_its_values(): void
    {
        config(['nina' => ['image' => ['max-dimension' => 123]]]);
        (new \MrJohnMain\Nina\Providers\AppServiceProvider($this->app))->register();

        $this->assertSame(600, config('nina.image.dimensions.preview.x'));
    }

    public function test_the_framework_resolves_the_configured_user_model(): void
    {
        config(['auth.providers.users.model' => HostUser::class]);

        $this->assertInstanceOf(HostUser::class, \MrJohnMain\Nina\Helpers\User::newModel());
    }

    public function test_admin_user_saves_use_the_configured_user_model(): void
    {
        config(['auth.providers.users.model' => HostUser::class]);
        HostUser::$saved = false;
        $admin = $this->user(['level' => 3]);
        $target = $this->user();

        $this->actingAs($admin)
            ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->put('/admin/user/'.$target->id, ['id' => $target->id, 'name' => 'Updated Name', 'email' => $target->email]);

        $this->assertTrue(HostUser::$saved);
    }

    public function test_a_new_user_with_a_password_is_not_sent_a_set_password_link(): void
    {
        Notification::fake();

        $user = User::create(['name' => 'Has Password', 'email' => 'has@example.invalid', 'password' => 'hash', 'active' => true]);

        Notification::assertNotSentTo($user, Password::class);
    }

    public function test_a_new_user_without_a_password_is_sent_a_set_password_link(): void
    {
        Notification::fake();

        $user = User::create(['name' => 'No Password', 'email' => 'none@example.invalid', 'active' => true]);

        Notification::assertSentTo($user, Password::class);
    }

    public function test_invitation_only_registration_requires_a_reference(): void
    {
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->post('/register', ['name' => 'New Person', 'email' => 'new@example.invalid', 'password' => 'A-Long-Password-1', 'password_confirmation' => 'A-Long-Password-1']);

        $this->assertNull(User::where('email', 'new@example.invalid')->first());
    }

    public function test_open_registration_needs_no_reference(): void
    {
        config(['nina.registration.mode' => 'open']);
        Notification::fake();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->post('/register', ['name' => 'New Person', 'email' => 'new@example.invalid', 'password' => 'A-Long-Password-1', 'password_confirmation' => 'A-Long-Password-1']);

        $user = User::where('email', 'new@example.invalid')->first();

        $this->assertSame(0, (int) $user->level);
        Notification::assertNotSentTo($user, Password::class);
    }

    public function test_open_registration_ignores_a_submitted_level(): void
    {
        config(['nina.registration.mode' => 'open']);
        Notification::fake();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->post('/register', ['name' => 'New Person', 'email' => 'new@example.invalid', 'password' => 'A-Long-Password-1', 'password_confirmation' => 'A-Long-Password-1', 'level' => 4]);

        $this->assertSame(0, (int) User::where('email', 'new@example.invalid')->first()->level);
    }

    public function test_a_deactivated_user_loses_their_session(): void
    {
        $user = $this->user(['active' => false]);

        $this->actingAs($user)->get('/user/edit')->assertRedirect();

        $this->assertGuest();
    }

    public function test_an_active_user_keeps_their_session(): void
    {
        $user = $this->user();

        $this->actingAs($user)->get('/user/edit')->assertOk();
    }

    public function test_requests_are_not_logged_with_the_log_component_off(): void
    {
        config(['nina.components.log' => false]);

        $this->get('/');

        $this->assertSame(0, DB::table('log_activity')->count());
    }

    public function test_requests_are_logged_with_the_log_component_on(): void
    {
        $this->get('/');

        $this->assertSame(1, DB::table('log_activity')->count());
    }

    public function test_old_log_rows_can_be_pruned(): void
    {
        DB::table('log_activity')->insert([
            ['path' => 'old', 'ip' => '127.0.0.1', 'created_at' => now()->subDays(100)],
            ['path' => 'new', 'ip' => '127.0.0.1', 'created_at' => now()->subDays(10)],
        ]);

        $this->artisan('nina:prune-logs', ['--days' => 90])->assertExitCode(0);

        $this->assertSame(['new'], DB::table('log_activity')->pluck('path')->all());
    }

    public function test_logs_are_not_pruned_without_a_retention_period(): void
    {
        DB::table('log_activity')->insert(['path' => 'old', 'ip' => '127.0.0.1', 'created_at' => now()->subDays(1000)]);

        $this->artisan('nina:prune-logs')->assertExitCode(0);

        $this->assertSame(1, DB::table('log_activity')->count());
    }

    public function test_analytics_wait_for_cookie_consent(): void
    {
        config(['cookie-consent.enabled' => true]);
        \MrJohnMain\Nina\Models\Setting::create(['key' => 'google-analytics', 'value' => 'G-TEST']);

        $this->assertStringNotContainsString('googletagmanager', view('nina::common.analytics')->render());
    }

    public function test_analytics_load_after_cookie_consent(): void
    {
        config(['cookie-consent.enabled' => true]);
        \MrJohnMain\Nina\Models\Setting::create(['key' => 'google-analytics', 'value' => 'G-TEST']);
        request()->cookies->set(config('cookie-consent.cookie_name'), '1');

        $this->assertStringContainsString('googletagmanager', view('nina::common.analytics')->render());
    }

    public function test_a_guest_cannot_populate_the_image_cache_for_a_hidden_image(): void
    {
        $image = new \MrJohnMain\Nina\Models\Image(['type' => 'page', 'filename' => 'a.jpg', 'active' => false, 'reference' => 'r']);
        $image->save();

        $image->cache('/tmp/a.jpg');

        $this->assertSame(0, DB::table('image_cache')->count());
    }

    public function test_a_signed_in_viewer_does_not_populate_the_shared_image_cache(): void
    {
        $image = new \MrJohnMain\Nina\Models\Image(['type' => 'page', 'filename' => 'a.jpg', 'active' => true, 'reference' => 'r']);
        $image->save();
        $this->actingAs($this->user());

        $image->cache('/tmp/a.jpg');

        $this->assertSame(0, DB::table('image_cache')->count());
    }

    public function test_every_column_holding_personal_data_has_an_erasure_decision(): void
    {
        $undecided = [];

        foreach (Schema::getTables(config('database.default') === 'mysql' ? DB::getDatabaseName() : null) as $table) {
            $name = $table['name'];

            foreach (['user_id', 'email', 'sender_id'] as $column) {
                if (Schema::hasColumn($name, $column) && ! array_key_exists($name, Erasure::tables()) && ! array_key_exists($name, Erasure::KEPT)) {
                    $undecided[] = $name.'.'.$column;
                }
            }
        }

        $this->assertSame([], $undecided);
    }

    public function test_erasure_removes_rows_linked_by_id_and_by_email(): void
    {
        $user = $this->user(['email' => 'gone@example.invalid']);
        LogAccess::logFailure($user->email, 'restore', 'Bad password');
        DB::table('log_activity')->insert(['user_id' => $user->id, 'path' => 'x', 'ip' => '127.0.0.1']);
        DB::table('password_reset_tokens')->insert(['email' => $user->email, 'token' => 't']);

        Erasure::forUser($user);

        $this->assertSame(0, DB::table('log_access')->where('email', $user->email)->count() + DB::table('log_activity')->where('user_id', $user->id)->count() + DB::table('password_reset_tokens')->where('email', $user->email)->count());
    }

    public function test_erasure_removes_replies_to_their_tickets(): void
    {
        $user = $this->user();
        $help = DB::table('help')->insertGetId(['user_id' => $user->id, 'name' => 'Ticket', 'content' => 'Text']);
        DB::table('help_comments')->insert(['help_id' => $help, 'user_id' => $this->user()->id, 'content' => 'Reply']);

        Erasure::forUser($user);

        $this->assertSame(0, DB::table('help_comments')->count());
    }

    public function test_erasure_leaves_other_users_alone(): void
    {
        $user = $this->user();
        $other = $this->user();
        DB::table('log_activity')->insert(['user_id' => $other->id, 'path' => 'x', 'ip' => '127.0.0.1']);

        Erasure::forUser($user);

        $this->assertSame(1, DB::table('log_activity')->where('user_id', $other->id)->count());
    }

    public function test_a_host_can_add_its_own_tables_to_erasure(): void
    {
        Schema::create('host_records', fn ($table) => $table->integer('user_id'));
        Erasure::register('host_records');
        $user = $this->user();
        DB::table('host_records')->insert(['user_id' => $user->id]);

        Erasure::forUser($user);
        $remaining = DB::table('host_records')->count();
        Schema::drop('host_records');

        $this->assertSame(0, $remaining);
    }

    /** Tables that only join two others, which need no timestamps */
    private const PIVOTS = [
        'article_categories', 'article_media', 'article_publish_dates', 'article_tags', 'basket_item_options', 'faq_media', 'form_media',
        'form_response_recipients', 'gallery_media', 'order_item_options', 'page_media', 'post_categories', 'post_media',
        'post_publish_dates', 'post_tags', 'product_categories', 'product_publish_dates', 'product_related', 'product_tags',
        'registration_token_categories', 'user_categories',
    ];

    /** Columns named like keys that are not keys to other tables */
    private const NOT_KEYS = ['subscription_items.meter_id', 'calendars.google_calendar_id'];

    private function ninaTables(): array
    {
        return array_values(array_diff(array_column(Schema::getTables(config('database.default') === 'mysql' ? DB::getDatabaseName() : null), 'name'), ['migrations', 'sqlite_sequence']));
    }

    public function test_every_table_but_a_pivot_has_both_timestamps(): void
    {
        $missing = [];

        foreach (array_diff($this->ninaTables(), self::PIVOTS) as $table) {
            foreach (['created_at', 'updated_at'] as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    $missing[] = $table.'.'.$column;
                }
            }
        }

        $this->assertSame([], $missing);
    }

    public function test_every_key_to_another_table_is_indexed(): void
    {
        $unindexed = [];

        foreach ($this->ninaTables() as $table) {
            $indexed = array_merge(...array_column(Schema::getIndexes($table), 'columns'));

            foreach (Schema::getColumnListing($table) as $column) {
                if (str_ends_with($column, '_id') && ! in_array($column, $indexed, true) && ! in_array($table.'.'.$column, self::NOT_KEYS, true)) {
                    $unindexed[] = $table.'.'.$column;
                }
            }
        }

        $this->assertSame([], $unindexed);
    }
}
