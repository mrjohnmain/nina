<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Models\ProductCombination;
use MrJohnMain\Nina\Models\ProductOption;
use MrJohnMain\Nina\Tests\CommerceTestCase;

/**
 * A jumper with 2 large red ones and 3 small blue ones, and none of the other two.
 */
class CombinationsTest extends CommerceTestCase
{
    private const AJAX = ['HTTP_X-Requested-With' => 'XMLHttpRequest'];

    private Product $jumper;

    private ProductOption $large;

    private ProductOption $small;

    private ProductOption $red;

    private ProductOption $blue;

    protected function setUp(): void
    {
        parent::setUp();

        $this->jumper = $this->product(['name' => 'Jumper', 'combination_stock' => true]);
        $this->large = $this->option($this->jumper);
        $this->small = $this->option($this->jumper, [], 'Small');
        $this->red = $this->option($this->jumper, [], 'Red', 'Colour');
        $this->blue = $this->option($this->jumper, [], 'Blue', 'Colour');
        $this->stock(2, $this->large, $this->red);
        $this->stock(3, $this->small, $this->blue);
        $this->stock(0, $this->small, $this->red);
    }

    private function stock(int $quantity, ProductOption ...$options): ProductCombination
    {
        return $this->jumper->combinations()->create(['options' => ProductCombination::key($options), 'quantity' => $quantity]);
    }

    private function left(): array
    {
        return [$this->jumper->fresh()->stockFor([$this->large, $this->red]), $this->jumper->fresh()->stockFor([$this->blue, $this->small])];
    }

    private function save(array $fields)
    {
        return $this->admin()->put(route('admin.product.update', $this->jumper->id), ['name' => 'Jumper', 'reference' => $this->jumper->reference] + $fields, self::AJAX);
    }

    public function test_each_combination_has_its_own_stock(): void
    {
        $this->assertSame([2, 3], $this->left());
        $this->addToBasket($this->jumper, 2, $this->large, $this->red)->assertSessionMissing('error');
        $this->addToBasket($this->jumper, 1, $this->large, $this->red)->assertSessionHas('error', 'There are only 2 of Jumper (Colour: Red, Size: Large) left.');
    }

    public function test_one_with_none_left_cannot_be_bought(): void
    {
        $this->addToBasket($this->jumper, 1, $this->small, $this->red)->assertSessionHas('error', 'Jumper (Colour: Red, Size: Small) has sold out.');
    }

    public function test_one_never_given_any_stock_cannot_be_bought(): void
    {
        $this->addToBasket($this->jumper, 1, $this->large, $this->blue)->assertSessionHas('error', 'Jumper (Colour: Blue, Size: Large) has sold out.');
    }

    public function test_an_order_takes_only_its_own_combination(): void
    {
        $this->addToBasket($this->jumper, 2, $this->large, $this->red);
        $this->addToBasket($this->jumper, 1, $this->small, $this->blue);
        $this->checkout()->assertSessionMissing('error');

        $this->assertSame([0, 2], $this->left());
        $this->assertSame([5, 5], [$this->large->fresh()->quantity, $this->red->fresh()->quantity]);
        $this->assertSame($this->jumper->id, Order::first()->items->first()->combination->product->id);
    }

    public function test_stock_goes_back_where_it_came_from_even_if_the_product_has_changed(): void
    {
        $this->addToBasket($this->jumper, 2, $this->large, $this->red);
        $this->checkout();
        $this->jumper->update(['combination_stock' => false]);

        app(Checkout::class)->abandon(Order::first());

        $this->assertSame([2, 5], [$this->jumper->combinationOf([$this->large, $this->red])->quantity, $this->large->fresh()->quantity]);
    }

    public function test_the_last_one_cannot_be_sold_twice(): void
    {
        $this->addToBasket($this->jumper, 2, $this->large, $this->red);

        Order::created(fn () => ProductCombination::query()->update(['quantity' => 1]));

        $this->checkout()->assertSessionHas('error', 'Jumper (Colour: Red, Size: Large) has just sold out.');
        $this->assertSame(0, Order::count());
    }

    public function test_the_page_knows_what_can_be_bought_together(): void
    {
        $combinations = [[$this->large->id, $this->red->id], [$this->small->id, $this->blue->id]];

        $this->get('/product/'.$this->jumper->reference)->assertOk()->assertSee('data-combinations="'.json_encode($combinations).'"', false)->assertDontSee('sold out');
    }

    public function test_an_option_with_nothing_left_in_any_combination_is_sold_out(): void
    {
        $this->jumper->combinationOf([$this->small, $this->blue])->update(['quantity' => 0]);

        $this->get('/product/'.$this->jumper->reference)->assertSee('Small, sold out')->assertSee('Blue, sold out')->assertDontSee('Large, sold out')->assertSee('Add to basket');
    }

    public function test_a_product_with_no_combination_left_is_sold_out(): void
    {
        ProductCombination::query()->update(['quantity' => 0]);

        $this->get('/product/'.$this->jumper->reference)->assertSee('Sold out')->assertDontSee('Add to basket');
    }

    public function test_combinations_with_an_option_that_is_turned_off_are_not_offered(): void
    {
        $this->red->update(['active' => false]);

        $this->assertSame([[$this->small->id, $this->blue->id]], $this->jumper->combinationsInStock($this->jumper->optionGroups())->all());
    }

    public function test_a_product_left_with_one_kind_of_option_uses_their_own_stock(): void
    {
        $this->red->optionType->update(['active' => false]);

        $this->addToBasket($this->jumper, 5, $this->large)->assertSessionMissing('error');
    }

    public function test_untracked_stock_rules_nothing_out(): void
    {
        config(['nina.commerce.track-stock' => false]);

        $this->get('/product/'.$this->jumper->reference)->assertDontSee('data-combinations')->assertDontSee('sold out');
        $this->addToBasket($this->jumper, 9, $this->large, $this->blue)->assertSessionMissing('error');
    }

    public function test_the_form_lists_every_combination(): void
    {
        $this->admin()->get(route('admin.product.edit', $this->jumper->id), self::AJAX)->assertOk()
            ->assertSee('Count stock for each combination')
            ->assertSeeInOrder(['Red, Large', 'Red, Small', 'Blue, Large', 'Blue, Small']);
    }

    public function test_stock_is_set_from_the_form(): void
    {
        $key = ProductCombination::key([$this->blue, $this->large]);
        $this->jumper->update(['combination_stock' => false]);

        $this->save(['combination_stock' => 1, 'product_combination_quantity' => [$key => 7], 'product_combination_quantity_was' => [$key => 0]])->assertOk();

        $this->assertSame(7, $this->jumper->fresh()->stockFor([$this->large, $this->blue]));
    }

    public function test_saving_something_else_does_not_put_back_what_has_sold_meanwhile(): void
    {
        $key = ProductCombination::key([$this->large, $this->red]);
        $option = [$this->large->id => '5'];

        // The form was opened when there were 2 large red ones, 10 products and 5 large ones
        $this->jumper->combinationOf([$this->large, $this->red])->update(['quantity' => 1]);
        $this->jumper->newQuery()->whereKey($this->jumper->id)->update(['quantity' => 9]);
        $this->large->update(['quantity' => 4]);

        $this->save([
            'content' => 'New words', 'quantity' => '10', 'quantity_was' => '10',
            'product_combination_quantity' => [$key => '2'], 'product_combination_quantity_was' => [$key => '2'],
            'product_option_id' => [$this->large->id], 'product_option_type_value_id' => [$this->large->id => $this->large->product_option_type_value_id],
            'product_option_quantity' => $option, 'product_option_quantity_was' => $option, 'product_option_active' => [$this->large->id => 1],
        ])->assertOk();

        $this->assertSame([1, 9, 4, 'New words'], [$this->left()[0], $this->jumper->fresh()->quantity, $this->large->fresh()->quantity, $this->jumper->fresh()->content]);
    }

    public function test_a_combination_that_does_not_exist_is_not_saved(): void
    {
        $other = $this->option($this->product());

        $this->save(['product_combination_quantity' => [$this->large->id.'-'.$other->id => 5, $this->large->id.'-'.$this->small->id => 5]])->assertOk();

        $this->assertSame(3, ProductCombination::count());
    }

    public function test_a_negative_quantity_is_refused(): void
    {
        $this->admin()->putJson(route('admin.product.update', $this->jumper->id), ['name' => 'Jumper', 'reference' => 'jumper', 'product_combination_quantity' => ['1-2' => -1]])->assertJsonValidationErrors('product_combination_quantity.1-2');
    }

    public function test_the_form_explains_why_there_is_nothing_to_combine(): void
    {
        $scarf = $this->product();
        $this->option($scarf);

        $this->admin()->get(route('admin.product.edit', $scarf->id), self::AJAX)->assertSee('Save its options first.')->assertDontSee('combination-stock');
        $this->get(route('admin.product.create'), self::AJAX)->assertOk()->assertSee('Save its options first.');
    }
}
