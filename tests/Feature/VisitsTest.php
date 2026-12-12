<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use MrJohnMain\Nina\Models\LogVisit;
use MrJohnMain\Nina\Tests\FeatureTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class VisitsTest extends FeatureTestCase
{
    private const CHROME = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36';

    private const IPHONE = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.0 Mobile/15E148 Safari/604.1';

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->get('about', fn () => 'About us');
    }

    private function visit(string $path, array $headers = [], string $ip = '192.0.2.1')
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip])->get($path, $headers + ['Accept' => 'text/html,application/xhtml+xml', 'Accept-Language' => 'en-GB', 'User-Agent' => self::CHROME]);
    }

    public function test_a_page_is_recorded_with_who_looked_and_where_from(): void
    {
        $user = $this->user();
        $this->actingAs($user)->visit('/about', ['Referer' => 'https://www.example.com/shops/list?key=secret', 'User-Agent' => self::IPHONE])->assertOk();

        $visit = LogVisit::sole();
        $this->assertSame(['/about', true, true, 'referral', 'example.com', 'https://www.example.com/shops/list', 'Phone', 'Safari'], [$visit->path, $visit->found, $visit->entry, $visit->source, $visit->referrer, $visit->referrer_url, $visit->device, $visit->browser]);
        $this->assertEquals([$user->id, '192.0.2.1'], [$visit->user_id, $visit->ip]);
    }

    public function test_someone_who_comes_back_is_one_visitor(): void
    {
        $this->visit('/about');
        $this->travel(10)->days();
        $this->visit('/about');
        $this->visit('/about', [], '192.0.2.2');

        $this->assertSame([3, 2], [LogVisit::count(), LogVisit::distinct()->count('visitor')]);
    }

    public function test_an_account_is_one_visitor_wherever_it_is_used(): void
    {
        $this->actingAs($this->user());
        $this->visit('/about');
        $this->visit('/about', ['User-Agent' => self::IPHONE], '192.0.2.2');

        $this->assertSame(1, LogVisit::distinct()->count('visitor'));
    }

    public static function sources(): array
    {
        return [
            'nowhere' => ['', '', 'direct', null],
            'google' => ['https://www.google.co.uk/', '', 'search', null],
            'a search engine that says' => ['https://duckduckgo.com/?q=Wool+Shop', '', 'search', 'wool shop'],
            'bing' => ['https://www.bing.com/search?q=knitting', '', 'search', 'knitting'],
            'gmail, which is within google' => ['https://mail.google.com/', '', 'email', null],
            'gemini, which is within google' => ['https://gemini.google.com/', '', 'assistant', null],
            'chatgpt' => ['https://chatgpt.com/', '', 'assistant', null],
            'a short link' => ['https://t.co/abc', '', 'social', null],
            'something that ends like one' => ['https://notgoogle.com/?q=secret', '', 'referral', null],
            'something that looks like one' => ['https://google.com.example.org/', '', 'referral', null],
            'a campaign' => ['https://www.facebook.com/', '?utm_campaign=winter&utm_term=hats', 'campaign', 'hats'],
            'google with words' => ['https://www.google.com/search?hl=en&q=Wool', '', 'search', 'wool'],
            'a google link, whose words are an address' => ['https://www.google.com/url?q=https://example.com/', '', 'search', null],
            'another country' => ['https://search.naver.com/search.naver?query=yarn', '', 'search', 'yarn'],
            'chatgpt, which names itself' => ['', '?utm_source=chatgpt.com', 'assistant', null],
            'an advert' => ['https://www.google.com/', '?gclid=abc', 'campaign', null],
            'facebook\'s app, which sends no referrer' => ['', '?fbclid=abc', 'social', null],
            'a newsletter' => ['', '?utm_source=mailchimp&utm_medium=email&utm_campaign=winter', 'email', null],
            'an android app' => ['android-app://com.google.android.gm/', '', 'email', null],
            'a google document' => ['https://docs.google.com/', '', 'referral', null],
            'nonsense' => ['http:///', '?utm_campaign[]=a', 'direct', null],
        ];
    }

    #[DataProvider('sources')]
    public function test_where_people_come_from_is_known(string $referrer, string $query, string $source, ?string $term): void
    {
        $this->visit('/about'.$query, array_filter(['Referer' => $referrer]));

        $this->assertSame([$source, $term], [LogVisit::sole()->source, LogVisit::sole()->search_term]);
    }

    public function test_one_site_has_one_name(): void
    {
        foreach (['https://l.facebook.com/', 'https://m.facebook.com/', 'https://www.facebook.com/'] as $referrer) {
            $this->visit('/about', ['Referer' => $referrer]);
        }

        $this->visit('/about?fbclid=abc');
        $this->visit('/about?gclid=abc');

        $this->assertSame(['facebook.com', 'google.com'], LogVisit::distinct()->orderBy('referrer')->pluck('referrer')->all());
        $this->assertSame('Google Ads', LogVisit::latest('id')->first()->campaign);
    }

    public function test_coming_back_from_paying_is_not_another_arrival(): void
    {
        $this->visit('/about', ['Referer' => 'https://checkout.stripe.com/']);
        $this->visit('/about', ['Referer' => 'http://www.localhost/']);

        $this->assertSame([false, false], LogVisit::pluck('entry')->all());
    }

    public function test_moving_around_the_site_is_not_another_arrival(): void
    {
        $this->visit('/about', ['Referer' => 'http://localhost/']);

        $this->assertSame([false, null, null], [LogVisit::sole()->entry, LogVisit::sole()->source, LogVisit::sole()->referrer]);
    }

    public function test_a_broken_link_is_recorded_and_a_guess_is_not(): void
    {
        $this->visit('/wp-login.php')->assertNotFound();
        $this->assertSame(0, LogVisit::count());

        $this->visit('/old-page', ['Referer' => 'http://localhost/about'])->assertNotFound();
        $this->assertSame(['/old-page', false, '/about'], [LogVisit::sole()->path, LogVisit::sole()->found, LogVisit::sole()->referrer]);
    }

    public static function ignored(): array
    {
        return [
            'a robot' => ['/about', ['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)']],
            'a script' => ['/about', ['Accept-Language' => '']],
            'a page loaded in advance' => ['/about', ['Sec-Purpose' => 'prefetch;prerender']],
            'a frame' => ['/about', ['Sec-Fetch-Dest' => 'iframe']],
            'part of a page' => ['/about', ['X-Requested-With' => 'XMLHttpRequest']],
            'a password link' => ['/password/reset/secret-token', []],
        ];
    }

    #[DataProvider('ignored')]
    public function test_what_is_not_a_visitor_or_is_a_secret_is_left_out(string $path, array $headers): void
    {
        $this->visit($path, $headers);

        $this->assertSame(0, LogVisit::count());
    }

    public function test_staff_are_not_visitors_but_other_users_are(): void
    {
        $this->actingAs($this->user(['level' => 1]))->visit('/about');
        $this->assertSame(0, LogVisit::count());

        $this->actingAs($this->user())->visit('/about');
        $this->assertSame(1, LogVisit::count());
    }

    public function test_nothing_is_recorded_when_it_is_off(): void
    {
        config(['nina.components.visits' => false]);
        $this->visit('/about');

        $this->assertSame(0, LogVisit::count());
    }

    public function test_a_page_is_still_shown_if_it_cannot_be_recorded(): void
    {
        DB::statement('alter table log_visits rename to log_visits_gone');

        try {
            $this->visit('/about')->assertOk();
        } finally {
            DB::statement('alter table log_visits_gone rename to log_visits');
        }
    }

    public function test_old_visits_are_removed_on_their_own_schedule(): void
    {
        $this->visit('/about');
        $this->travel(761)->days();
        $this->visit('/about');

        $this->artisan('nina:prune-logs')->assertSuccessful();

        $this->assertSame(1, LogVisit::count());
    }
}
