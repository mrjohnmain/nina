<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Notifications\Order\Confirmation;
use MrJohnMain\Nina\Tests\CommerceTestCase;

/**
 * Runs the code in the guides, so that nobody is given any that does not work.
 */
class GuideTest extends CommerceTestCase
{
    /** One of them changes a table, which MySQL cannot take back, so each starts with a new database */
    protected function connectionsToTransact(): array
    {
        return [];
    }

    protected function setUp(): void
    {
        RefreshDatabaseState::$migrated = false;

        parent::setUp();
    }

    protected function tearDown(): void
    {
        RefreshDatabaseState::$migrated = false;
        File::delete(base_path('nina.json'));

        parent::tearDown();
    }

    private const DOCS = __DIR__.'/../../../docs/source/';

    /** The code block on a page which has this in it */
    private function sample(string $page, string $containing, string $language = 'php'): string
    {
        preg_match_all('/^```'.$language.'\n(.*?)^```/ms', file_get_contents(self::DOCS.$page.'.md'), $blocks);

        return collect($blocks[1])->firstOrFail(fn ($block) => str_contains($block, $containing));
    }

    public function test_products_can_be_created_as_the_guide_does(): void
    {
        $this->artisan('migrate:data')->assertExitCode(0);

        eval($this->sample('shop', 'Product::create'));

        $hat = Product::findByReference('hat');
        $this->assertSame([12.0, 5, 20.0], [$hat->priceFor($hat->options), $hat->stockFor($hat->options), $hat->vat_percentage]);
        $this->addToBasket($hat, 1, $hat->options->first())->assertSessionMissing('error');
    }

    public function test_the_guides_settings_work(): void
    {
        config(['nina' => array_replace_recursive(config('nina'), eval($this->sample('shop', "'countries' =>")))]);
        $this->addToBasket($this->product());

        $this->get('/checkout')->assertOk()->assertSee('Royal Mail, £3.95')->assertSee('Collect in person, free')->assertSee('Ireland');
        $this->checkout(['delivery_method' => 'post', 'country' => ['billing' => 'IE']])->assertSessionHasNoErrors();

        $this->assertEquals([3.95, 0.66], [Order::first()->delivery, Order::first()->vat]);
    }

    public function test_a_gift_message_can_be_asked_for(): void
    {
        File::put(base_path('nina.json'), $this->sample('shop-recipes', 'gift_message', 'json'));
        $this->addToBasket($this->product());

        $this->get('/checkout')->assertSee('Gift message')->assertSee('We will write it on a card');
        $this->checkout(['parameters' => ['gift_message' => 'Happy birthday']])->assertSessionHasNoErrors();

        $order = Order::first();
        $this->get($order->url)->assertSee('Happy birthday');
        $this->assertStringContainsString('Happy birthday', (string) (new Confirmation($order))->toMail($order)->render());
        $this->admin()->get(route('admin.order.show', $order->id))->assertSee('Happy birthday');
    }

    public function test_customers_can_be_given_a_tracking_number(): void
    {
        File::put(base_path('nina.json'), $this->sample('shop-recipes', 'tracking', 'json'));
        $order = $this->paidOrder();
        $this->get($order->url)->assertDontSee('Tracking number');

        $this->admin()->put(route('admin.order.parameters', $order->id), ['parameters' => ['tracking' => 'RM123']])->assertOk();

        $this->get($order->url)->assertSee('Tracking number')->assertSee('RM123');
        $this->assertStringContainsString('RM123', (string) (new \MrJohnMain\Nina\Notifications\Order\Shipped($order->fresh()))->toMail($order)->render());
    }

    public function test_delivery_can_be_charged_by_country(): void
    {
        config(['nina' => array_replace_recursive(config('nina'), eval($this->sample('shop-recipes', "'europe' =>")))]);
        $this->addToBasket($this->product());

        $this->checkout(['delivery_method' => 'uk', 'country' => ['billing' => 'FR']])->assertSessionHasErrors('delivery_method');
        $this->checkout(['delivery_method' => 'europe', 'country' => ['billing' => 'FR']])->assertSessionHasNoErrors();
    }

    public function test_delivery_can_be_charged_by_weight(): void
    {
        config(['nina' => array_replace_recursive(config('nina'), eval($this->sample('shop-recipes', "'per-kg' => 1.5")))]);
        eval($this->sample('shop-recipes', 'class OrderTotals extends'));
        eval($this->sample('shop-recipes', 'OrderTotals::class, \App'));
        $this->assertIsArray(json_decode($this->sample('shop-recipes', '"weight"', 'json'), true));
        $anvil = $this->product(['name' => 'Anvil']);
        $anvil->parameters()->create(['key' => 'weight', 'value' => '10']);
        $this->addToBasket($anvil, 2);
        $this->addToBasket($this->product());

        $delivery = fn ($method) => $this->basket()->fresh()->totals($method)->delivery;
        $this->assertSame([3300, 0], [$delivery('post'), $delivery('collect')]);

        $this->addToBasket($this->product(), 8);
        $this->assertSame(0, $delivery('post'));
    }

    public function test_orders_can_be_sent_to_a_warehouse(): void
    {
        Http::fake();
        eval($this->sample('shop-recipes', 'class SendToWarehouse'));
        eval($this->sample('shop-recipes', 'SendToWarehouse::class);'));
        $order = $this->paidOrder();

        Http::assertSent(fn ($request) => $request['reference'] === $order->reference && $request['lines'][0]['quantity'] === 2 && $request['address']['postcode'] === 'AB45 1AA' && str_starts_with($request['lines'][0]['sku'], 'product'));
    }

    public function test_products_can_be_imported_more_than_once(): void
    {
        config(['nina.path.image.upload.product' => storage_path('guide/upload'), 'nina.path.image.full.product' => storage_path('guide/full')]);
        $picture = tempnam(sys_get_temp_dir(), 'guide').'.png';
        imagepng(imagecreatetruecolor(2, 2), $picture);
        $vat_rate_id = $this->vatRate(20)->id;
        $rows = [['sku' => 'J-1', 'name' => 'Jumper', 'description' => 'Warm', 'price' => 30, 'category' => 'Knitwear', 'picture' => $picture, 'stock' => [['Large', 'Red', 4], ['Small', 'Red', 0]]]];

        eval($this->sample('shop-recipes', 'foreach($rows as $row)'));
        eval($this->sample('shop-recipes', 'foreach($rows as $row)'));
        $this->artisan('cache:run')->assertExitCode(0);

        $jumper = Product::findByReference('J-1');
        $this->assertSame([1, 3, 2, 1], [Product::count(), $jumper->options()->count(), $jumper->combinations()->count(), $jumper->images()->count()]);
        $this->assertFileExists(storage_path('guide/full/'.$jumper->images()->first()->filename));
        $this->assertFileExists($picture);
        $this->assertSame(['Knitwear'], \MrJohnMain\Nina\Library\Category::product()->pluck('name')->all());
        $this->addToBasket($jumper, 4, ...$jumper->options()->whereHas('value', fn ($value) => $value->whereIn('name', ['Large', 'Red']))->get())->assertSessionMissing('error');

        $category = $jumper->categories()->first();
        eval($this->sample('shop-recipes', '$category->products()->each'));
        $this->assertEquals(24, $jumper->fresh()->cost);
        File::deleteDirectory(storage_path('guide'));
        File::delete($picture);
    }

    public function test_an_order_can_be_paid_for_in_person(): void
    {
        $product = $this->product();

        eval($this->sample('shop-recipes', '->charge($order);'));

        $this->assertSame(['Paid', 'sam@example.com'], [Order::first()->status, Order::first()->routeNotificationForMail()]);
        $this->get(Order::first()->url)->assertOk()->assertSee('Scarf');
    }

    public function test_products_can_be_listed_on_a_sites_own_pages(): void
    {
        $hat = $this->product(['name' => 'Hat', 'cost' => 10]);
        $this->option($hat);
        $this->option($hat, ['cost' => 12], 'Huge');
        $this->product(['name' => 'Secret', 'active' => false]);

        eval($this->sample('shop-recipes', 'Product::visible()->with'));

        $page = \Illuminate\Support\Facades\Blade::render($this->sample('shop-recipes', '[$least, $most] = $product', 'blade'), ['products' => $products]);
        $this->assertMatchesRegularExpression('/Hat<\/a>\s+From £10\.00/', $page);
        $this->assertStringNotContainsString('Secret', $page);
    }

    public function test_an_emails_subject_can_be_changed(): void
    {
        eval($this->sample('shop-recipes', 'class OrderConfirmation'));
        $order = $this->placedOrder();

        $this->assertSame('Thank you from '.config('app.name').', order '.$order->reference, (new \App\Notifications\OrderConfirmation($order))->toMail($order)->subject);
    }

    public function test_a_shops_tests_can_do_without_stripe(): void
    {
        eval($this->sample('shop-recipes', 'class FakePayments'));
        $stripe = new \Tests\FakePayments();
        $this->app->instance(\MrJohnMain\Nina\Library\StripePayments::class, $stripe);
        $checkout = app(\MrJohnMain\Nina\Library\Checkout::class);

        $given_up = $this->placedOrder();
        $checkout->abandon($given_up);
        $bought = $this->placedOrder();
        $stripe = new \Tests\FakePayments();
        $this->app->instance(\MrJohnMain\Nina\Library\StripePayments::class, $stripe);
        $checkout = app(\MrJohnMain\Nina\Library\Checkout::class);
        $stripe->pay();
        $checkout->sync($bought);
        $checkout->refund($this->payment($bought), 5);

        $this->assertSame(['Cancelled', 'Paid', [500], []], [$given_up->refresh()->status, $bought->refresh()->status, $stripe->refunds, $this->stripe->requests]);
    }

    public function test_every_address_the_guides_mention_exists(): void
    {
        $addresses = collect(Route::getRoutes())->map(fn ($route) => '/'.preg_replace('/\{[^}]+\}/', '*', trim($route->uri(), '/')));
        $missing = [];

        foreach (['shop', 'shop-recipes', 'commerce'] as $page) {
            preg_match_all('#`(?:(?:POST|PUT|DELETE) )?(/[\w/{}-]+)`#', file_get_contents(self::DOCS.$page.'.md'), $mentioned);

            foreach (array_unique($mentioned[1]) as $address) {
                if (! $addresses->contains(preg_replace('/\{[^}]+\}/', '*', $address)) && ! in_array($address, ['/admin', '/pretend/mail'])) {
                    $missing[] = $page.': '.$address;
                }
            }
        }

        $this->assertSame([], $missing);
    }

    public function test_every_view_the_guides_mention_exists(): void
    {
        $missing = [];

        foreach (['shop', 'shop-recipes', 'commerce', 'admin'] as $page) {
            preg_match_all("/(?:nina::|nina:view )([a-z][\w.-]+\.[\w.-]*\w)/", file_get_contents(self::DOCS.$page.'.md'), $mentioned);

            foreach (array_unique($mentioned[1]) as $view) {
                if (! str_contains($view, '*') && ! view()->exists('nina::'.$view)) {
                    $missing[] = $page.': '.$view;
                }
            }
        }

        $this->assertSame([], $missing);
    }
}
