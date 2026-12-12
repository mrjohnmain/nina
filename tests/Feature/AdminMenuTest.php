<?php

namespace MrJohnMain\Nina\Tests\Feature;

use MrJohnMain\Nina\Library\AdminMenu;
use MrJohnMain\Nina\Models\Currency;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class AdminMenuTest extends FeatureTestCase
{
    private function areas(int $level)
    {
        $user = $this->user(['level' => $level]);
        $this->actingAs($user);

        return AdminMenu::areas($user);
    }

    public function test_everyone_has_the_areas_they_can_use(): void
    {
        $this->assertSame(['Home', 'Content'], $this->areas(1)->keys()->all());
        $this->assertSame(['Home', 'Shop', 'Content', 'People', 'Site'], $this->areas(2)->keys()->all());
    }

    public function test_the_highest_pages_need_the_highest_levels(): void
    {
        $pages = fn ($level) => $this->areas($level)['Site']['pages']->pluck('name')->all();

        $this->assertSame([false, false], [in_array('Settings', $pages(2)), in_array('Updates', $pages(3))]);
        $this->assertSame([true, true], [in_array('Settings', $pages(3)), in_array('Updates', $pages(4))]);
    }

    public function test_every_page_in_the_menu_opens_for_whoever_is_offered_it(): void
    {
        foreach ([1, 2, 3, 4] as $level) {
            foreach ($this->areas($level)->flatMap(fn ($area) => $area['pages'])->reject(fn ($page) => str_contains($page['url'], 'version')) as $page) {
                $this->get($page['url'])->assertOk();
            }
        }
    }

    public function test_a_component_that_is_off_is_left_out(): void
    {
        config(['nina.components.commerce' => false]);

        $this->assertSame(['Products', 'Option Types', 'Attribute Types'], $this->areas(2)['Shop']['pages']->pluck('name')->all());
    }

    public function test_the_current_area_and_page_are_marked(): void
    {
        $order = Order::create(['currency_id' => Currency::main()->id]);
        $this->actingAs($this->user(['level' => 2]));

        $this->get(route('admin.order.show', $order->id))->assertSeeInOrder(['aria-current="true"', 'Shop', 'aria-current="page"', '>Orders'], false);
    }

    public function test_a_page_outside_the_menu_is_under_home(): void
    {
        $this->assertSame(['Home'], $this->areas(2)->where('active', true)->keys()->all());
    }

    public function test_orders_to_send_are_counted_in_the_menu(): void
    {
        Order::create(['currency_id' => Currency::main()->id, 'charged_at' => now()]);
        Order::create(['currency_id' => Currency::main()->id]);

        $this->assertSame(1, $this->areas(2)['Shop']['count']);
    }

    public function test_each_page_has_one_heading(): void
    {
        $this->actingAs($this->user(['level' => 4]));

        foreach (['/admin', '/admin/order', '/admin/commerce', '/admin/user', '/admin/post/full'] as $path) {
            $this->assertSame(1, substr_count($this->get($path)->assertOk()->getContent(), '<h1'), $path);
        }
    }

    public function test_its_script_is_allowed_by_the_content_security_policy(): void
    {
        config(['nina.security.csp' => 'enforce']);

        $this->assertMatchesRegularExpression('/<script nonce="[^"]+">\s+\(function\(\) \{\s+var theme/', $this->actingAs($this->user(['level' => 2]))->get('/admin')->getContent());
    }
}
