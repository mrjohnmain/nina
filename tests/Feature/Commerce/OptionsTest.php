<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Models\Basket;
use MrJohnMain\Nina\Models\BasketItem;
use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Models\ProductOption;
use MrJohnMain\Nina\Models\Shop;
use MrJohnMain\Nina\Tests\CommerceTestCase;

/**
 * A hat that costs £10, or £12 if it is large, and £11.50 if it is red.
 */
class OptionsTest extends CommerceTestCase
{
    private Product $hat;

    private ProductOption $large;

    private ProductOption $small;

    private ProductOption $red;

    private ProductOption $blue;

    protected function setUp(): void
    {
        parent::setUp();

        $this->hat = $this->product(['name' => 'Hat', 'cost' => 10]);
        $this->large = $this->option($this->hat, ['cost' => 12]);
        $this->small = $this->option($this->hat, [], 'Small');
        $this->red = $this->option($this->hat, ['cost' => 11.5], 'Red', 'Colour');
        $this->blue = $this->option($this->hat, [], 'Blue', 'Colour');
    }

    public function test_one_line_can_have_several_options(): void
    {
        $this->addToBasket($this->hat, 2, $this->large, $this->red)->assertSessionMissing('error');

        $this->assertSame([1, 2], [BasketItem::count(), BasketItem::first()->options()->count()]);
        $this->get('/basket')->assertSee('Size: Large')->assertSee('Colour: Red')->assertSee('£13.50 each')->assertSee('£27.00');
    }

    public function test_the_same_choices_share_a_line_whatever_order_they_come_in(): void
    {
        $this->addToBasket($this->hat, 1, $this->large, $this->red);
        $this->addToBasket($this->hat, 1, $this->red, $this->large);
        $this->addToBasket($this->hat, 1, $this->large, $this->blue);

        $this->assertSame([2, 1], BasketItem::pluck('quantity')->all());
    }

    public function test_one_of_each_has_to_be_chosen(): void
    {
        $this->addToBasket($this->hat, 1, $this->large)->assertSessionHas('error', 'Please choose one Colour for Hat.');
        $this->addToBasket($this->hat)->assertSessionHas('error', 'Please choose one Colour and one Size for Hat.');
    }

    public function test_two_of_the_same_kind_cannot_be_chosen(): void
    {
        $this->post('/basket/item', ['product_id' => $this->hat->id, 'options' => [$this->large->id, $this->small->id, $this->red->id]])->assertSessionHas('error', 'Please choose one Size for Hat.');
    }

    public function test_a_choice_left_blank_is_explained(): void
    {
        $this->post('/basket/item', ['product_id' => $this->hat->id, 'options' => ['']])->assertSessionHasErrors(['options.0' => 'The option field is required.']);
    }

    public function test_the_product_page_asks_for_each(): void
    {
        $this->get('/product/'.$this->hat->reference)->assertOk()
            ->assertSee('name="options['.$this->large->product_option_type_id.']"', false)
            ->assertSee('name="options['.$this->red->product_option_type_id.']"', false)
            ->assertSee('Large (+£2.00)')->assertSee('Red (+£1.50)')->assertSeeText('From £10.00');
    }

    public function test_the_range_of_prices_is_found(): void
    {
        $this->assertSame([10.0, 13.5], $this->hat->priceRange());
    }

    public function test_an_unpriced_product_can_be_sold_by_its_options(): void
    {
        $this->hat->update(['cost' => 0]);

        $this->assertSame(23.5, $this->hat->priceFor([$this->large, $this->red]));
    }

    public function test_the_scarcest_option_decides_how_many_there_are(): void
    {
        $this->red->update(['quantity' => 1]);

        $this->assertSame(1, $this->hat->stockFor([$this->large, $this->red->fresh()]));
        $this->addToBasket($this->hat, 2, $this->large, $this->red)->assertSessionHas('error', 'There are only 1 of Hat in Colour: Red left.');
    }

    public function test_lines_that_share_an_option_share_its_stock(): void
    {
        $this->red->update(['quantity' => 3]);
        $this->addToBasket($this->hat, 2, $this->large, $this->red);

        $this->addToBasket($this->hat, 2, $this->small, $this->red)->assertSessionHas('error', 'There are only 3 of Hat in Colour: Red left, and your basket already has 2.');
        $this->addToBasket($this->hat, 1, $this->small, $this->red)->assertSessionMissing('error');
    }

    public function test_every_option_is_taken_from_stock_and_given_back(): void
    {
        $this->addToBasket($this->hat, 2, $this->large, $this->red);
        $this->addToBasket($this->hat, 1, $this->small, $this->red);
        $this->checkout()->assertSessionMissing('error');
        $stock = fn () => [$this->large->fresh()->quantity, $this->small->fresh()->quantity, $this->red->fresh()->quantity, $this->hat->fresh()->quantity];
        $this->assertSame([3, 4, 2, 10], $stock());

        app(Checkout::class)->abandon(Order::first());

        $this->assertSame([5, 5, 5, 10], $stock());
    }

    public function test_an_order_names_every_option(): void
    {
        $this->addToBasket($this->hat, 1, $this->large, $this->red);
        $this->checkout();
        $item = Order::first()->items->first();
        $this->red->delete();

        $this->assertSame(['Hat (Colour: Red, Size: Large)', 2], [$item->name, $item->options()->count()]);
        $this->assertSame('Hat (Colour: Red, Size: Large)', $this->stripe->sent('checkout/sessions')[0]['params']['line_items'][0]['price_data']['product_data']['name']);
        $this->get(Order::first()->url)->assertSee('Hat (Colour: Red, Size: Large)');
    }

    public function test_an_option_removed_since_stops_the_order(): void
    {
        $this->addToBasket($this->hat, 1, $this->large, $this->red);
        $this->red->delete();

        $this->checkout()->assertSessionHas('error', 'Hat (Colour: Red, Size: Large) is no longer available.');
    }

    public function test_a_kind_of_option_that_is_turned_off_is_not_asked_for(): void
    {
        $this->red->optionType->update(['active' => false]);

        $this->get('/product/'.$this->hat->reference)->assertDontSee('Colour');
        $this->addToBasket($this->hat, 1, $this->large)->assertSessionMissing('error');
    }

    public function test_a_kind_with_none_left_sells_out_the_product(): void
    {
        $this->hat->options()->whereKey([$this->red->id, $this->blue->id])->update(['quantity' => 0]);

        $this->get('/product/'.$this->hat->reference)->assertSee('Sold out')->assertDontSee('Add to basket');
    }

    public function test_logging_in_matches_lines_by_all_of_their_options(): void
    {
        $user = $this->user();
        $this->actingAs($user);
        $this->addToBasket($this->hat, 1, $this->large, $this->red);
        $this->app['auth']->logout();
        $this->addToBasket($this->hat, 1, $this->large, $this->red);
        $this->addToBasket($this->hat, 1, $this->large, $this->blue);

        $this->post('/login', ['email' => $user->email, 'password' => 'correct-password']);

        $this->assertSame([2, 1], Basket::where('user_id', $user->id)->first()->items()->orderBy('id')->pluck('quantity')->all());
    }

    public function test_a_line_remembers_which_shop_sold_it(): void
    {
        $shop = Shop::create(['name' => 'Market', 'reference' => 'market', 'active' => true]);
        $this->hat->update(['shop_id' => $shop->id]);
        $this->addToBasket($this->hat, 1, $this->large, $this->red);
        $this->checkout();
        $this->hat->update(['shop_id' => null]);

        $this->assertSame($shop->id, Order::first()->items->first()->shop->id);
    }
}
