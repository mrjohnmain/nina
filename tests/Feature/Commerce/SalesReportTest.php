<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Support\Facades\DB;
use MrJohnMain\Nina\Helpers\Chart;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Library\SalesReport;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Models\ProductCombination;
use MrJohnMain\Nina\Tests\CommerceTestCase;

/**
 * Looked at on Wednesday 17 June 2026.
 */
class SalesReportTest extends CommerceTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-06-17 12:00:00');
    }

    private function sale(string $when, float $cost = 10, array $attributes = [], ?Product $product = null, int $quantity = 1): Order
    {
        $order = Order::create($attributes + ['currency_id' => \MrJohnMain\Nina\Models\Currency::main()->id, 'name' => 'Sam Buyer', 'cost' => $cost, 'created_at' => $when, 'ordered_at' => $when, 'charged_at' => $when]);

        if ($product) {
            $order->items()->create(['product_id' => $product->id, 'currency_id' => $order->currency_id, 'name' => $product->name, 'quantity' => $quantity, 'cost' => $cost / $quantity, 'exchange_rate' => $order->exchange_rate ?? 1]);
        }

        return $order->refresh();
    }

    private function figures(string $range = SalesReport::DEFAULT_RANGE): array
    {
        return (new SalesReport($range))->figures();
    }

    public function test_sales_are_compared_with_the_time_before(): void
    {
        $this->sale('2026-06-16', 30);
        $this->sale('2026-06-11', 10);
        $this->sale('2026-06-10', 20);
        $this->sale('2026-06-03', 99);

        $this->assertSame([[40.0, 20.0], [2, 1], [20.0, 20.0]], [$this->figures('7-days')['sales'], $this->figures('7-days')['orders'], $this->figures('7-days')['average']]);
    }

    public function test_only_orders_that_were_paid_for_and_kept_are_sales(): void
    {
        $this->sale('2026-06-16', 30, ['charged_at' => null]);
        $this->sale('2026-06-16', 30, ['cancelled_at' => now()]);

        $this->assertSame([[0.0, 0.0], [0, 0], [null, null]], [$this->figures()['sales'], $this->figures()['orders'], $this->figures()['average']]);
    }

    public function test_refunds_are_taken_off_the_day_of_the_sale(): void
    {
        $order = $this->sale('2026-06-16', 30);
        $order->payments()->create(['currency_id' => 1, 'reference' => 'a', 'cost' => 20, 'refunded' => 5]);
        $order->payments()->create(['currency_id' => 1, 'reference' => 'b', 'cost' => 10, 'refunded' => 2.5]);

        $this->assertSame([22.5, 7.5, 22.5], [$this->figures()['sales'][0], $this->figures()['refunds'][0], (new SalesReport())->timeline()[28]['sales']]);
    }

    public function test_every_currency_is_counted_in_the_main_one(): void
    {
        $euro = $this->currency();
        $this->sale('2026-06-16', 10);
        $this->sale('2026-06-16', 25, ['currency_id' => $euro->id, 'exchange_rate' => 2]);
        $euro->delete();

        $this->assertSame(22.5, $this->figures()['sales'][0]);
        $this->assertSame([['Euro', 1, 12.5], ['GBP', 1, 10.0]], (new SalesReport())->currencies()->map(fn ($row) => [$row['currency']->name, $row['orders'], $row['sales']])->all());
    }

    public function test_checkouts_that_were_given_up_on_are_noticed(): void
    {
        $this->sale('2026-06-16');
        $this->sale('2026-06-16', 10, ['ordered_at' => null, 'charged_at' => null]);

        $this->assertSame([50, null], array_map(fn ($figure) => $figure === null ? null : (int) $figure, $this->figures()['finished']));
    }

    public function test_each_day_has_a_column(): void
    {
        $this->sale('2026-06-17 00:00:00', 5);
        $this->sale('2026-06-15 23:59:59', 10);
        $this->sale('2026-06-15 00:00:00', 10);

        $timeline = (new SalesReport('7-days'))->timeline();

        $this->assertSame(['11 Jun', '12 Jun', '13 Jun', '14 Jun', '15 Jun', '16 Jun', '17 Jun'], $timeline->pluck('label')->all());
        $this->assertSame([0, 0, 0, 0, 2, 0, 1], $timeline->pluck('orders')->all());
        $this->assertSame([20.0, 5.0], [$timeline[4]['sales'], $timeline[6]['sales']]);
    }

    public function test_longer_times_are_in_weeks_and_months(): void
    {
        $this->sale('2026-06-14');
        $this->sale('2026-06-15');
        $this->sale('2025-07-01');
        $weeks = (new SalesReport('13-weeks'))->timeline();
        $months = (new SalesReport('12-months'))->timeline();

        $this->assertSame([13, 'Week of 8 Jun', 1, 'Week of 15 Jun', 1], [$weeks->count(), $weeks[11]['label'], $weeks[11]['orders'], $weeks[12]['label'], $weeks[12]['orders']]);
        $this->assertSame([12, 'Jul 2025', 1, 'Jun 2026', 2], [$months->count(), $months[0]['label'], $months[0]['orders'], $months[11]['label'], $months[11]['orders']]);
    }

    public function test_the_end_of_a_long_month_does_not_shift_the_columns(): void
    {
        $this->travelTo('2026-03-31 12:00:00');
        $this->sale('2025-04-01');

        $months = (new SalesReport('12-months'))->timeline();

        $this->assertSame(['Apr 2025', 1, 'Feb 2026', 'Mar 2026'], [$months[0]['label'], $months[0]['orders'], $months[10]['label'], $months[11]['label']]);
        $this->assertSame([1, 0], $this->figures('12-months')['orders']);
    }

    public function test_the_best_sellers_are_ranked_by_how_many(): void
    {
        [$scarf, $hat] = [$this->product(), $this->product(['name' => 'Hat'])];
        $this->sale('2026-06-16', 100, [], $scarf);
        $this->sale('2026-06-16', 30, [], $hat, 3);
        $this->sale('2026-01-01', 30, [], $scarf, 9);
        $hat->delete();

        $this->assertSame([['Hat', 3, 30.0], ['Scarf', 1, 100.0]], (new SalesReport())->bestSellers()->map(fn ($row) => [$row['product']->name, $row['units'], $row['sales']])->all());
        $this->assertSame(1, (new SalesReport())->bestSellers(1)->count());
        $this->assertSame(4, $this->figures()['units'][0]);
    }

    public function test_the_most_viewed_products_show_what_they_sold(): void
    {
        [$scarf, $hat] = [$this->product(), $this->product(['name' => 'Hat'])];
        $this->get('/product/'.$hat->reference);
        $this->get('/product/'.$hat->reference);
        $this->get('/product/'.$scarf->reference);
        $this->sale('2026-06-16', 10, [], $scarf, 2);

        $this->assertSame([['Hat', 2, 0], ['Scarf', 1, 2]], (new SalesReport())->mostViewed()->map(fn ($row) => [$row['product']->name, $row['views'], $row['units']])->all());
    }

    public function test_stock_is_counted_wherever_a_product_keeps_it(): void
    {
        $this->product(['quantity' => 7]);
        $this->product(['name' => 'Free', 'cost' => 0]);
        $this->product(['name' => 'Hidden', 'active' => false]);
        $hat = $this->product(['name' => 'Hat']);
        $this->option($hat, ['quantity' => 2]);
        $jumper = $this->product(['name' => 'Jumper', 'combination_stock' => true]);
        $large = $this->option($jumper);
        $red = $this->option($jumper, [], 'Red', 'Colour');
        $blue = $this->option($jumper, [], 'Blue', 'Colour');
        $jumper->combinations()->create(['options' => ProductCombination::key([$large, $red]), 'quantity' => 4]);

        $this->assertSame(['Jumper (Blue, Large)' => 0, 'Hat (Size: Large)' => 2, 'Jumper (Red, Large)' => 4, 'Scarf' => 7], (new SalesReport())->stock()->pluck('quantity', 'name')->all());
    }

    public function test_too_many_combinations_to_name_are_counted_together(): void
    {
        $jumper = $this->product(['name' => 'Jumper', 'combination_stock' => true]);

        foreach (range(1, 15) as $number) {
            $size = $this->option($jumper, [], 'S'.$number);
            $colour = $this->option($jumper, [], 'C'.$number, 'Colour');
            $jumper->combinations()->create(['options' => ProductCombination::key([$size, $colour]), 'quantity' => 2]);
        }

        $this->assertSame(['Jumper' => 30], (new SalesReport())->stock()->pluck('quantity', 'name')->all());
    }

    public function test_more_products_do_not_take_more_queries(): void
    {
        $count = function () {
            DB::enableQueryLog();
            DB::flushQueryLog();
            (new SalesReport())->stock();

            return count(DB::getQueryLog());
        };
        $add = fn () => $this->option($this->product(['vat_rate_id' => $this->vatRate(20)->id]));
        $add();
        $count();
        $before = $count();
        $add();
        $add();

        $this->assertSame($before, $count());
    }

    public function test_the_page_shows_all_of_it(): void
    {
        $scarf = $this->product(['quantity' => 3]);
        $this->product(['name' => 'Gloves', 'quantity' => 0]);
        $this->currency();
        $this->get('/product/'.$scarf->reference);
        $this->post('/currency', ['code' => 'EUR']);
        $euros = $this->paidOrder($scarf, 1);
        $this->sale('2026-06-16', 30, [], $scarf);

        $this->admin()->get('/admin/commerce')->assertOk()
            ->assertSee('£42.50')->assertSee('2 sold')->assertSee('1 view')->assertSee($euros->reference)
            ->assertSee('1 sold out, and 1 with 5 or fewer left.')->assertSee('Gloves')->assertSee('Sales by currency')
            ->assertSee('data-tip="£12.50"', false)->assertSee('17 Jun, 1 order')->assertDontSee('Nobody can pay yet');
    }

    public function test_a_shop_that_is_not_ready_says_what_is_missing(): void
    {
        config(['cashier.secret' => null]);

        $this->admin()->get('/admin/commerce')->assertOk()->assertSee('Nobody can pay yet')->assertSee('There is nothing to buy yet')->assertSee('Everything paid for has been sent')->assertSee('Nothing before to compare');
    }

    public function test_a_shop_that_does_not_count_stock_says_so(): void
    {
        config(['nina.commerce.track-stock' => false]);

        $this->admin()->get('/admin/commerce')->assertSee('This site does not count its stock.');
    }

    public function test_orders_beyond_those_listed_are_counted(): void
    {
        foreach (range(1, 10) as $day) {
            $this->sale('2026-06-'.$day);
        }

        $this->admin()->get('/admin/commerce')->assertSee('Orders to send, 10 now')->assertSee('2 more');
    }

    public function test_the_range_can_be_changed(): void
    {
        $this->admin()->get('/admin/commerce?range=12-months')->assertOk()->assertSee('Jul 2025');
        $this->get('/admin/commerce?range=nonsense')->assertOk()->assertSee('19 May');
        $this->get('/admin/commerce?range[]=x')->assertOk();
    }

    public function test_it_is_only_for_administrators(): void
    {
        $this->actingAs($this->user(['level' => 1]))->get('/admin/commerce')->assertRedirect();
    }

    public function test_the_menu_leads_to_it(): void
    {
        $this->admin()->get('/admin')->assertOk()->assertSee(route('admin.commerce.index'))->assertSee('Orders to Send');
    }

    public function test_an_axis_ends_at_a_round_number(): void
    {
        $this->assertSame([2, 2, 4, 10, 20, 200, 2000], array_map(Chart::ceiling(...), [0, 1.5, 3, 9, 11, 120, 2000]));
    }

    public function test_numbers_are_short_enough_for_an_axis(): void
    {
        $this->assertSame(['0', '9,000', '12.5K', '3M'], array_map(Chart::compact(...), [0, 9000, 12500, 3000000]));
    }

    public function test_changes_are_described(): void
    {
        $this->assertSame([['up', 'Up 50%'], ['down', 'Down 25%'], ['level', 'No change'], null, null], [Chart::change(15, 10), Chart::change(7.5, 10), Chart::change(10, 10), Chart::change(10, 0), Chart::change(null, 10)]);
    }

    public function test_a_column_can_never_be_less_than_nothing(): void
    {
        $this->assertEquals([0, 0, 50], [Chart::share(-5, 10), Chart::share(5, 0), Chart::share(5, 10)]);
    }
}
