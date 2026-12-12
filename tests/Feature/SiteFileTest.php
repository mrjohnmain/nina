<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use MrJohnMain\Nina\Library\Parameter;
use MrJohnMain\Nina\Library\Permission;
use MrJohnMain\Nina\Library\SiteFile;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Tests\CommerceTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class SiteFileFixture
{
    public static $result = [];

    public static function result()
    {
        return self::$result;
    }

    public static function fails()
    {
        throw new \LogicException('The site\'s mistake');
    }

    public static function washes($product)
    {
        return ['hot' => 'Hot, for '.$product->name];
    }
}

/**
 * What a site can add to the admin area through nina.json, and that it can do no more than add.
 */
class SiteFileTest extends CommerceTestCase
{
    private const DOCS = __DIR__.'/../../docs/source/nina-json.md';

    private const AJAX = ['HTTP_X-Requested-With' => 'XMLHttpRequest'];

    protected function tearDown(): void
    {
        File::delete(base_path('nina.json'));

        foreach (['vendor/nina', 'admin', 'email'] as $directory) {
            File::deleteDirectory(resource_path('views/'.$directory));
        }

        parent::tearDown();
    }

    private function siteFile(array|string $contents): void
    {
        File::put(base_path('nina.json'), is_string($contents) ? $contents : json_encode($contents));
        clearstatcache();
    }

    private function siteView(string $name, string $contents): void
    {
        $path = resource_path('views/'.str_replace('.', '/', $name).'.blade.php');
        File::ensureDirectoryExists(dirname($path));
        File::put($path, $contents);
        view()->getFinder()->flush();
        view()->prependNamespace('nina', resource_path('views/vendor/nina'));
    }

    private function sample(string $language, string $containing): string
    {
        preg_match_all('/^```'.$language.'\n(.*?)^```/ms', File::get(self::DOCS), $blocks);

        return collect($blocks[1])->firstOrFail(fn ($block) => str_contains($block, $containing));
    }

    // The examples in the documentation

    public function test_a_page_can_be_added_as_documented(): void
    {
        $this->siteFile($this->sample('json', '"workshop"'));
        $this->siteView('admin.workshop', $this->sample('blade', 'workshop'));
        class_exists('App\Admin\Workshop') || eval($this->sample('php', 'class Workshop'));
        $this->paidOrder();

        $this->assertSame([], SiteFile::problems());
        $this->admin()->get('/admin/site/workshop')->assertOk()->assertSee('1 orders are waiting to be made.')->assertSee('Workshop');
        $this->assertSame(url('/admin/site/workshop'), $this->menu('/admin/site/workshop')['Making']['Workshop']);
        $this->assertSame('hammer', collect($this->panel('/admin')['shell']['areas'])->firstWhere('name', 'Making')['icon']);
    }

    public function test_a_page_can_lead_to_a_route_as_documented(): void
    {
        $this->siteFile($this->sample('json', '"batches"'));
        $this->assertStringContainsString('a route that does not exist', SiteFile::problems()[0]);
        $this->admin()->get('/admin')->assertOk()->assertDontSee('Batches');

        Route::get('/admin/batch', fn () => 'Batches')->name('admin.batch.index');
        Route::getRoutes()->refreshNameLookups();

        $this->assertSame([], SiteFile::problems());
        $this->assertContains(url('/admin/batch'), collect($this->menu('/admin'))->collapse()->all());
        $this->assertContains('boxes-stacked', array_column($this->panel('/admin')['shell']['areas'], 'icon'));
        $this->get('/admin/site/batches')->assertNotFound();
    }

    public function test_charts_can_be_added_as_documented(): void
    {
        $this->siteFile($this->sample('json', '"vouchers"'));
        class_exists('App\Charts\Vouchers') || eval($this->sample('php', 'class Vouchers'));
        $this->voucher();
        $this->addToBasket($this->product());
        $this->post('/basket/voucher', ['code' => 'SALE']);
        $this->checkout();
        $this->webhook('checkout.session.completed', $this->stripe->pay('cs1'));

        $this->assertSame([], SiteFile::problems());
        $this->admin()->get('/admin/commerce')->assertOk()->assertSee('Orders using a voucher')->assertSee('1 used');
        $this->get('/admin')->assertOk()->assertSee('Customers')->assertDontSee('Orders using a voucher');
    }

    public function test_the_documented_fields_are_valid(): void
    {
        foreach (['"weight"', '"packed_by"'] as $sample) {
            $this->siteFile($this->sample('json', $sample));

            $this->assertSame([], SiteFile::problems());
        }
    }

    public function test_the_documented_permissions_can_be_given(): void
    {
        $this->siteFile($this->sample('json', '"run_workshop"'));
        $user = $this->user();

        $this->admin()->get(route('admin.user.edit', $user->id), self::AJAX)->assertOk()->assertSee('Can run the workshop')->assertSee('Can order wood');
    }

    public function test_every_documented_list_is_complete(): void
    {
        $page = File::get(self::DOCS);

        foreach (array_merge(Parameter::RECORDS, \MrJohnMain\Nina\Library\AdminCharts::PAGES, \MrJohnMain\Nina\Library\AdminCharts::TYPES, array_keys(SiteFile::LEVELS)) as $name) {
            $this->assertStringContainsString('`'.$name.'`', $page);
        }
    }

    // Fields

    public static function records(): array
    {
        return array_map(fn ($type) => [$type], array_combine(Parameter::RECORDS, Parameter::RECORDS));
    }

    #[DataProvider('records')]
    public function test_every_kind_of_record_shows_its_fields(string $type): void
    {
        $this->siteFile(['parameters' => [$type => ['extra' => ['name' => 'Something extra', 'type' => 'text', 'help' => 'Some help']]]]);
        $this->admin();

        $field = $this->panelField($type === 'order' ? route('admin.order.show', $this->placedOrder()->id) : route('admin.'.$type.'.create'), 'parameters.extra');

        $this->assertSame(['Something extra', 'text', 'Some help'], [$field['label'], $field['type'], $field['help']]);
    }

    #[DataProvider('records')]
    public function test_every_kind_of_record_can_keep_them(string $type): void
    {
        $class = 'MrJohnMain\Nina\Models\\'.ucfirst($type);

        $this->assertContains(\MrJohnMain\Nina\Traits\Parameterable::class, class_uses_recursive($class));
    }

    private function saveProduct(array $parameters)
    {
        $product = Product::first() ?? $this->product();

        return $this->admin()->putJson(route('admin.product.update', $product->id), ['name' => 'Scarf', 'reference' => $product->reference, 'parameters' => $parameters]);
    }

    public function test_fields_are_saved(): void
    {
        $this->siteFile($this->sample('json', '"weight"'));

        $this->saveProduct(['weight' => '2.5', 'care' => 'hand'])->assertSessionHasNoErrors();

        $this->assertSame(['Weight in kg' => '2.5', 'How to wash it' => 'By hand'], Parameter::shown(Product::first()));
        $this->assertSame('2.5', $this->panelField(route('admin.product.edit', Product::first()->id), 'parameters.weight')['value']);
    }

    public static function wrong(): array
    {
        return [
            'number' => [['type' => 'number'], 'heavy'],
            'email' => [['type' => 'email'], 'nobody'],
            'url' => [['type' => 'url'], 'nowhere'],
            'date' => [['type' => 'date'], 'never'],
            'select' => [['type' => 'select', 'options' => ['a' => 'A']], 'b'],
            'text' => [['type' => 'text'], str_repeat('a', 256)],
            'textarea' => [['type' => 'textarea'], str_repeat('a', 5001)],
            'checkbox' => [['type' => 'checkbox'], 'perhaps'],
            'required' => [['type' => 'text', 'required' => true], ''],
        ];
    }

    #[DataProvider('wrong')]
    public function test_fields_are_checked(array $definition, string $value): void
    {
        $this->siteFile(['parameters' => ['product' => ['extra' => ['name' => 'Extra Thing'] + $definition]]]);

        $response = $this->saveProduct(['extra' => $value])->assertJsonValidationErrors('parameters.extra');

        $this->assertStringContainsString('extra thing', $response->json('errors')['parameters.extra'][0]);
        $this->assertNull(Product::first()->getParameterValue('extra'));
    }

    public function test_fields_are_checked_on_a_new_record(): void
    {
        $this->siteFile($this->sample('json', '"weight"'));

        $this->admin()->postJson(route('admin.product.store'), ['name' => 'Hat', 'reference' => 'hat', 'parameters' => ['weight' => 'heavy']])->assertJsonValidationErrors('parameters.weight');

        $this->assertSame(0, Product::count());
    }

    public function test_a_users_fields_are_checked(): void
    {
        $this->siteFile($this->sample('json', '"max_designs"'));
        $user = $this->user();
        $save = fn ($value) => $this->admin()->putJson(route('admin.user.update', $user->id), ['id' => $user->id, 'name' => 'Sam', 'email' => $user->email, 'parameters' => ['max_designs' => $value]]);

        $save('many')->assertJsonValidationErrors('parameters.max_designs');
        $save('5')->assertOk();
        $this->postJson(route('admin.user.store'), ['name' => 'New', 'email' => 'new@example.invalid', 'parameters' => ['max_designs' => 'many']])->assertJsonValidationErrors('parameters.max_designs');

        $this->assertSame('5', $user->getParameterValue('max_designs'));
    }

    public function test_a_long_answer_is_kept(): void
    {
        $this->siteFile(['parameters' => ['product' => ['extra' => ['name' => 'Extra', 'type' => 'textarea']]]]);

        $this->saveProduct(['extra' => str_repeat('a', 5000)])->assertSessionHasNoErrors();

        $this->assertSame(5000, strlen(Product::first()->getParameterValue('extra')));
    }

    public function test_options_can_come_from_code(): void
    {
        $this->siteFile(['parameters' => ['product' => ['care' => ['name' => 'Care', 'type' => 'select', 'input_source' => SiteFileFixture::class.'::washes']]]]);

        $this->saveProduct(['care' => 'cold'])->assertJsonValidationErrors('parameters.care');
        $this->saveProduct(['care' => 'hot'])->assertSessionHasNoErrors();

        $this->assertSame(['Care' => 'Hot, for Scarf'], Parameter::shown(Product::first()));
    }

    public function test_one_records_values_do_not_reach_another(): void
    {
        $this->siteFile($this->sample('json', '"weight"'));
        [$heavy, $light] = [$this->product(), $this->product()];
        $heavy->setParameter('weight', 9);

        $fields = [Parameter::forParent($heavy), Parameter::forParent($light)];

        $this->assertSame(['9', null], [$fields[0]['weight']->value, $fields[1]['weight']->value]);
    }

    public function test_values_are_shown_as_people_read_them(): void
    {
        $this->siteFile(['parameters' => ['product' => ['a' => ['name' => 'A', 'type' => 'checkbox'], 'b' => ['name' => 'B', 'type' => 'date'], 'c' => ['name' => 'C', 'type' => 'text', 'default' => 'Usual'], 'd' => ['name' => 'D', 'type' => 'text']]]]);
        $product = $this->product();
        $product->setParameter('a', 1);
        $product->setParameter('b', '2026-12-25');

        $this->assertSame(['A' => 'Yes', 'B' => '25/12/2026', 'C' => 'Usual'], Parameter::shown($product));
    }

    // Orders

    public function test_the_checkout_only_takes_what_it_asks_for(): void
    {
        $this->siteFile($this->sample('json', '"packed_by"'));
        $this->addToBasket($this->product());
        $this->get('/checkout')->assertSee('Gift message')->assertDontSee('Tracking number')->assertDontSee('Packed by');

        $this->checkout(['parameters' => ['gift_message' => 'Enjoy', 'packed_by' => 'A customer', 'other' => 'x']])->assertSessionHasNoErrors();

        $this->assertSame(['gift_message' => 'Enjoy'], Order::first()->parameters()->pluck('value', 'key')->all());
    }

    public function test_the_checkout_checks_the_answers(): void
    {
        $this->siteFile(['parameters' => ['order' => [
            'wrap' => ['name' => 'Gift wrap', 'type' => 'select', 'options' => ['plain' => 'Plain', 'stars' => 'Stars'], 'required' => true, 'checkout' => true],
            'gift' => ['name' => 'It is a gift', 'type' => 'checkbox', 'checkout' => true],
            'note' => ['name' => 'Note', 'type' => 'textarea', 'checkout' => true],
            'by' => ['name' => 'Needed by', 'type' => 'date', 'checkout' => true],
        ]]]);
        $this->addToBasket($this->product());
        $this->get('/checkout')->assertOk()->assertSee('Gift wrap')->assertSee('Stars')->assertSee('type="date"', false);

        $this->checkout()->assertSessionHasErrors(['parameters.wrap' => 'The gift wrap field is required.']);
        $this->checkout(['parameters' => ['wrap' => 'gold']])->assertSessionHasErrors('parameters.wrap');
        $this->checkout(['parameters' => ['wrap' => 'stars', 'gift' => 0]])->assertSessionHasNoErrors();

        $this->get(Order::first()->url)->assertSee('Stars');
    }

    public function test_what_a_customer_types_is_escaped(): void
    {
        $this->siteFile($this->sample('json', '"packed_by"'));
        $this->addToBasket($this->product());
        $this->checkout(['parameters' => ['gift_message' => '<b>Hi</b> [here](http://evil.example)']]);
        $order = Order::first();

        $this->get($order->url)->assertDontSee('<b>Hi</b>', false);
        $email = (string) (new \MrJohnMain\Nina\Notifications\Order\Confirmation($order))->toMail($order)->render();
        $this->assertStringNotContainsString('href="http://evil.example', $email);
    }

    public function test_only_the_admin_area_shows_fields_that_are_not_for_the_customer(): void
    {
        $this->siteFile($this->sample('json', '"packed_by"'));
        $order = $this->paidOrder();

        $this->admin()->put(route('admin.order.parameters', $order->id), ['parameters' => ['packed_by' => 'Ada']])->assertOk();

        $this->assertSame('Ada', $this->panelField(route('admin.order.show', $order->id), 'parameters.packed_by')['value']);
        $this->get($order->url)->assertDontSee('Packed by');
    }

    public function test_an_orders_fields_are_checked_and_only_for_administrators(): void
    {
        $this->siteFile(['parameters' => ['order' => ['boxes' => ['name' => 'Boxes', 'type' => 'number']]]]);
        $order = $this->placedOrder();

        $this->actingAs($this->user())->put(route('admin.order.parameters', $order->id), ['parameters' => ['boxes' => 2]])->assertRedirect();
        $this->admin()->putJson(route('admin.order.parameters', $order->id), ['parameters' => ['boxes' => 'some']])->assertJsonValidationErrors('parameters.boxes');

        $this->assertNull($order->getParameterValue('boxes'));
    }

    // Pages

    private function page(array $page): void
    {
        $this->siteView('admin.extra', 'The extra page');
        $this->siteFile(['admin' => ['pages' => ['extra' => $page + ['name' => 'Extra', 'view' => 'admin.extra']]]]);
    }

    public function test_a_page_is_for_administrators_unless_it_says_otherwise(): void
    {
        $this->page([]);
        $this->get('/admin/site/extra')->assertRedirect('/login');
        $this->actingAs($this->user(['level' => 1]))->get('/admin/site/extra')->assertForbidden();
        $this->assertNotContains(url('/admin/site/extra'), collect($this->menu('/admin'))->collapse()->all());
        $this->actingAs($this->user(['level' => 2]))->get('/admin/site/extra')->assertOk()->assertSee('The extra page');

        $this->page(['level' => 'author']);
        $this->actingAs($this->user(['level' => 1]))->get('/admin/site/extra')->assertOk();
        $this->assertSame(['Extra' => url('/admin/site/extra')], $this->menu('/admin')['This Site']);
    }

    public function test_a_page_can_join_one_of_ninas_areas(): void
    {
        $this->page(['section' => 'shop']);

        $this->assertSame(['VAT Rates', 'Extra'], array_slice(array_keys($this->admin()->menu('/admin/site/extra', $current)['Shop']), -2));
        $this->assertSame(['Shop', 'Extra'], $current);
    }

    public function test_a_mistyped_level_lets_in_fewer_people_rather_than_more(): void
    {
        $this->page(['level' => 'admn']);

        $this->actingAs($this->user(['level' => 3]))->get('/admin/site/extra')->assertForbidden();
        $this->actingAs($this->user(['level' => 4]))->get('/admin/site/extra')->assertOk();
    }

    public function test_a_page_can_need_a_permission(): void
    {
        $this->page(['permission' => 'run_workshop']);
        $admin = $this->user(['level' => 2]);
        $this->actingAs($admin)->get('/admin/site/extra')->assertForbidden();

        $admin->permissions()->create(['key' => 'run_workshop', 'granted' => true]);

        $this->get('/admin/site/extra')->assertOk();
    }

    public function test_a_page_that_is_not_there_is_not_found(): void
    {
        $this->admin()->get('/admin/site/nothing')->assertNotFound();
    }

    // Charts

    private function chart(array $chart, $result = []): void
    {
        SiteFileFixture::$result = $result;
        $this->siteFile(['admin' => ['charts' => ['extra' => $chart + ['name' => 'Extra chart', 'source' => SiteFileFixture::class.'::result']]]]);
    }

    private function siteWidget(): ?array
    {
        return collect($this->admin()->panel('/admin')['widgets'])->firstWhere('key', 'site.extra')['data'];
    }

    public function test_a_sites_own_page_can_have_charts(): void
    {
        $this->siteView('admin.extra', '@include("nina::admin.commerce.chart.bars", ["name" => "Made", "marks" => collect([["label" => "<Hats>", "value" => 2, "shown" => "2 made"]])])');
        $this->siteFile(['admin' => ['pages' => ['extra' => ['name' => 'Extra', 'view' => 'admin.extra']]]]);

        preg_match('/data-admin-chart="([^"]+)"/', $this->admin()->get('/admin/site/extra')->assertOk()->getContent(), $chart);

        $this->assertSame(['bars', '<Hats>'], [json_decode(html_entity_decode($chart[1]), true)['type'], json_decode(html_entity_decode($chart[1]), true)['rows'][0]['label']]);
    }

    public function test_a_mark_needs_only_a_label_and_a_value(): void
    {
        $this->chart(['on' => 'sales', 'type' => 'columns', 'prefix' => '£'], [['label' => 'June', 'value' => 1234]]);

        $this->admin()->assertPanelSees('/admin/commerce', ['Extra chart', 'June', '1,234', '"prefix":"£"']);
    }

    public function test_a_chart_with_nothing_to_show_says_so(): void
    {
        $this->chart([]);

        $this->assertSame([], $this->siteWidget()['rows']);
    }

    public function test_a_figure_can_be_compared(): void
    {
        $this->chart(['type' => 'figure'], ['shown' => '42', 'figure' => [42, 21]]);

        $this->assertSame(['shown' => '42', 'change' => ['up', 'Up 100%']], $this->siteWidget());
    }

    public function test_a_chart_that_fails_leaves_the_page_alone(): void
    {
        Exceptions::fake();
        $this->chart(['on' => 'sales', 'source' => SiteFileFixture::class.'::fails']);

        $widgets = array_column($this->admin()->panel('/admin/commerce')['widgets'], 'data', 'key');

        $this->assertNull($widgets['site.extra']);
        $this->assertNotNull($widgets['best-sellers']);

        Exceptions::assertReported(\LogicException::class);
    }

    public function test_marks_that_make_no_sense_leave_the_page_alone(): void
    {
        Exceptions::fake();
        $this->chart([], [['name' => 'June']]);

        $this->assertNull($this->siteWidget());
    }

    // The admin area itself stays NINA's

    public function test_a_sites_copy_of_an_admin_page_is_ignored(): void
    {
        $this->siteView('vendor.nina.admin.order.index', 'Hijacked');
        $this->siteView('vendor.nina.layouts.panel', 'Hijacked');
        $this->siteView('vendor.nina.admin.common.menu', 'Hijacked');

        $this->admin()->get('/admin/order')->assertOk()->assertDontSee('Hijacked');
    }

    public function test_a_sites_copy_of_a_shared_part_is_only_for_its_public_pages(): void
    {
        $this->siteView('vendor.nina.order.details', 'The site\'s own details');
        $order = $this->paidOrder();

        $this->get($order->url)->assertSee('The site\'s own details', false);
        $this->admin()->get(route('admin.order.show', $order->id))->assertOk()->assertDontSee('The site\'s own details', false)->assertSee('Scarf');
        $this->get($order->url)->assertSee('The site\'s own details', false);
    }

    public function test_emails_sent_from_the_admin_area_are_still_the_sites(): void
    {
        $channels = new \Illuminate\Notifications\ChannelManager($this->app);
        Notification::swap($channels);
        $this->app->instance(\Illuminate\Contracts\Notifications\Dispatcher::class, $channels);
        $this->siteView('vendor.nina.email.order.shipped', 'Sent in the site\'s own words');
        $order = $this->paidOrder();

        $this->admin()->post(route('admin.order.ship', $order->id))->assertOk();

        $sent = $this->app['mailer']->getSymfonyTransport()->messages()->last()->getOriginalMessage();
        $this->assertStringContainsString('Sent in the site\'s own words', $sent->getHtmlBody());
    }

    // Mistakes

    public static function mistakes(): array
    {
        return [
            'not JSON' => ['{ "parameters": ', 'is not valid JSON'],
            'an unknown section' => [['paramters' => []], '"paramters", which means nothing'],
            'a record that cannot have fields' => [['parameters' => ['payment' => ['a' => ['name' => 'A', 'type' => 'text']]]], 'adds fields to "payment"'],
            'a field with no name' => [['parameters' => ['user' => ['a' => ['type' => 'text']]]], 'has no name'],
            'a field of no known type' => [['parameters' => ['user' => ['a' => ['name' => 'A', 'type' => 'colour']]]], 'a type that does not exist'],
            'a select with no options' => [['parameters' => ['user' => ['a' => ['name' => 'A', 'type' => 'select']]]], 'nothing to choose from'],
            'options from nowhere' => [['parameters' => ['user' => ['a' => ['name' => 'A', 'type' => 'select', 'input_source' => 'App\Nothing::here']]]], 'gets its options from something'],
            'a page with nothing on it' => [['admin' => ['pages' => ['a' => ['name' => 'A']]]], 'needs either a view or a route'],
            'a page with no such view' => [['admin' => ['pages' => ['a' => ['name' => 'A', 'view' => 'not.there']]]], 'a view that does not exist'],
            'a page with no such data' => [['admin' => ['pages' => ['a' => ['name' => 'A', 'view' => 'nina::order.index', 'data' => 'App\Nothing']]]], 'gets its data from something'],
            'a page with no such level' => [['admin' => ['pages' => ['a' => ['name' => 'A', 'view' => 'nina::order.index', 'level' => 'boss']]]], 'a level that does not exist'],
            'a chart on no such page' => [['admin' => ['charts' => ['a' => ['name' => 'A', 'on' => 'moon', 'source' => SiteFileFixture::class.'::result']]]], 'does not take charts'],
            'a chart of no such type' => [['admin' => ['charts' => ['a' => ['name' => 'A', 'type' => 'pie', 'source' => SiteFileFixture::class.'::result']]]], 'a type that does not exist'],
            'a chart from nowhere' => [['admin' => ['charts' => ['a' => ['name' => 'A', 'source' => ['x']]]]], 'gets its values from something'],
        ];
    }

    #[DataProvider('mistakes')]
    public function test_the_doctor_finds_mistakes_and_the_admin_area_survives_them(array|string $contents, string $problem): void
    {
        $this->siteFile($contents);

        $this->artisan('nina:doctor')->expectsOutputToContain($problem)->assertExitCode(1);
        $this->admin()->get('/admin')->assertOk();
    }

    public function test_the_doctor_mentions_copies_that_are_ignored(): void
    {
        $this->siteView('vendor.nina.admin.order.index', 'Hijacked');

        $this->artisan('nina:doctor')->expectsOutputToContain('copies of admin views');
    }

    public function test_the_people_with_a_permission_can_be_found(): void
    {
        $holder = $this->user(['active' => true]);
        $refused = $this->user(['active' => true]);
        $closed = $this->user(['active' => false]);

        $holder->permissions()->create(['key' => 'run_workshop', 'granted' => true]);
        $refused->permissions()->create(['key' => 'run_workshop', 'granted' => false]);
        $closed->permissions()->create(['key' => 'run_workshop', 'granted' => true]);

        $this->assertSame([$holder->id], Permission::usersWithPermission('run_workshop')->pluck('id')->all());
    }

    public function test_the_older_way_of_reading_the_file_still_works(): void
    {
        $this->siteFile(['permissions' => ['run_workshop' => 'Can run the workshop']]);

        $this->assertEquals([SiteFile::data(), SiteFile::data()], [Permission::load(), Parameter::load()]);
        $this->assertNotNull(Parameter::load());
    }

    public function test_a_site_without_the_file_has_no_problems(): void
    {
        $this->assertSame([[], null, []], [SiteFile::problems(), SiteFile::data(), SiteFile::section('admin.pages')]);
    }
}
