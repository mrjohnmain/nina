<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Support\Facades\Auth;
use MrJohnMain\Nina\Library\Basket as BasketLibrary;
use MrJohnMain\Nina\Models\Basket;
use MrJohnMain\Nina\Models\BasketItem;
use MrJohnMain\Nina\Tests\CommerceTestCase;

class BasketTest extends CommerceTestCase
{
    public function test_a_guest_can_fill_a_basket(): void
    {
        $this->addToBasket($this->product(), 2)->assertRedirect('/basket');

        $this->get('/basket')->assertOk()->assertSee('Scarf')->assertSee('£25.00');
    }

    public function test_an_empty_basket_says_so(): void
    {
        $this->get('/basket')->assertOk()->assertSee('Your basket is empty');
    }

    public function test_looking_at_the_basket_does_not_create_one(): void
    {
        $this->get('/basket');

        $this->assertSame(0, Basket::count());
    }

    public function test_the_menu_counts_what_is_in_the_basket(): void
    {
        $this->addToBasket($this->product(), 3);

        $this->get('/basket')->assertSee('basket-count">3<', false);
    }

    public function test_adding_the_same_thing_again_adds_to_its_line(): void
    {
        $product = $this->product();
        $this->addToBasket($product, 1);
        $this->addToBasket($product, 2);

        $this->assertSame([3], BasketItem::pluck('quantity')->all());
    }

    public function test_different_options_have_their_own_lines(): void
    {
        $product = $this->product();
        $this->addToBasket($product, 1, $this->option($product));
        $this->addToBasket($product, 1, $this->option($product, [], 'Small'));

        $this->assertSame(2, BasketItem::count());
    }

    public function test_the_basket_names_the_option(): void
    {
        $product = $this->product();
        $this->addToBasket($product, 1, $this->option($product));

        $this->get('/basket')->assertSee('Size: Large');
    }

    public function test_a_product_with_options_needs_one_chosen(): void
    {
        $product = $this->product();
        $this->option($product);

        $this->addToBasket($product)->assertSessionHas('error', 'Please choose one Size for Scarf.');
    }

    public function test_an_option_of_another_product_is_refused(): void
    {
        $this->addToBasket($this->product(), 1, $this->option($this->product()))->assertNotFound();
    }

    public function test_an_inactive_option_is_refused(): void
    {
        $product = $this->product();

        $this->addToBasket($product, 1, $this->option($product, ['active' => false]))->assertNotFound();
    }

    public function test_a_hidden_product_cannot_be_bought(): void
    {
        $this->addToBasket($this->product(['active' => false]))->assertNotFound();
    }

    public function test_a_product_for_members_cannot_be_bought_by_guests(): void
    {
        $this->addToBasket($this->product(['registered' => true]))->assertNotFound();
    }

    public function test_a_product_without_a_price_is_not_free(): void
    {
        $this->addToBasket($this->product(['cost' => 0]))->assertSessionHas('error', 'Scarf is no longer available.');
    }

    public function test_more_than_there_are_cannot_be_added(): void
    {
        $this->addToBasket($this->product(['quantity' => 2]), 3)->assertSessionHas('error', 'There are only 2 of Scarf left.');
    }

    public function test_nothing_is_saved_when_adding_is_refused(): void
    {
        $this->addToBasket($this->product(['quantity' => 2]), 3);

        $this->assertSame(0, BasketItem::count());
    }

    public function test_something_sold_out_cannot_be_added(): void
    {
        $this->addToBasket($this->product(['quantity' => 0]))->assertSessionHas('error', 'Scarf has sold out.');
    }

    public function test_stock_can_be_left_untracked(): void
    {
        config(['nina.commerce.track-stock' => false]);

        $this->addToBasket($this->product(['quantity' => 0]))->assertSessionMissing('error');
        $this->assertNull($this->product()->stockFor());
    }

    public function test_there_is_a_limit_on_one_thing(): void
    {
        config(['nina.commerce.max-quantity' => 5]);

        $this->addToBasket($this->product(), 6)->assertSessionHas('error', 'You can buy up to 5 of Scarf at once.');
    }

    public function test_a_negative_quantity_is_refused(): void
    {
        $this->addToBasket($this->product(), -1)->assertSessionHasErrors('quantity');
    }

    public function test_the_quantity_can_be_changed(): void
    {
        $this->addToBasket($this->product(), 1);

        $this->put('/basket/item/'.BasketItem::first()->id, ['quantity' => 4])->assertRedirect('/basket');

        $this->assertSame(4, BasketItem::first()->quantity);
    }

    public function test_changing_the_quantity_to_none_removes_it(): void
    {
        $this->addToBasket($this->product(), 1);

        $this->put('/basket/item/'.BasketItem::first()->id, ['quantity' => 0]);

        $this->assertSame(0, BasketItem::count());
    }

    public function test_something_can_be_removed(): void
    {
        $this->addToBasket($this->product(), 1);

        $this->delete('/basket/item/'.BasketItem::first()->id)->assertRedirect('/basket');

        $this->assertSame(0, BasketItem::count());
    }

    public function test_the_basket_can_be_emptied(): void
    {
        $this->addToBasket($this->product());
        $this->addToBasket($this->product());

        $this->delete('/basket')->assertRedirect('/basket');

        $this->assertSame(0, BasketItem::count());
    }

    public function test_someone_elses_basket_cannot_be_changed(): void
    {
        $theirs = Basket::create(['token' => 'theirs'])->items()->create(['product_id' => $this->product()->id, 'quantity' => 1]);
        $this->addToBasket($this->product());

        $this->delete('/basket/item/'.$theirs->id)->assertNotFound();
        $this->put('/basket/item/'.$theirs->id, ['quantity' => 5])->assertNotFound();

        $this->assertSame(1, $theirs->fresh()->quantity);
    }

    public function test_someone_with_no_basket_has_nothing_to_change(): void
    {
        $this->delete('/basket/item/1')->assertNotFound();
    }

    public function test_a_script_is_told_how_many_there_are(): void
    {
        $this->postJson('/basket/item', ['product_id' => $this->product()->id, 'quantity' => 2])->assertOk()->assertJsonPath('data.count', 2);
    }

    public function test_a_script_is_told_what_is_wrong(): void
    {
        $this->postJson('/basket/item', ['product_id' => $this->product(['quantity' => 0])->id])->assertStatus(422)->assertJsonPath('message', 'Scarf has sold out.');
    }

    public function test_something_deleted_since_is_explained(): void
    {
        $product = $this->product();
        $this->addToBasket($product);
        $product->delete();

        $this->get('/basket')->assertOk()->assertSee('Something we no longer sell is no longer available.');
    }

    public function test_the_price_follows_the_product(): void
    {
        $product = $this->product();
        $this->addToBasket($product);
        $product->update(['cost' => 20]);

        $this->get('/basket')->assertSee('£20.00');
    }

    public function test_a_users_basket_is_theirs_on_any_device(): void
    {
        $user = $this->user();
        $this->actingAs($user);
        $this->addToBasket($this->product(), 2);
        $this->flushSession();

        $this->actingAs($user)->get('/basket')->assertSee('Scarf');
    }

    public function test_logging_in_keeps_the_basket(): void
    {
        $user = $this->user();
        $this->addToBasket($this->product(), 2);

        $this->post('/login', ['email' => $user->email, 'password' => 'correct-password']);

        $this->assertSame(2, (int) $user->basket->items()->sum('quantity'));
    }

    public function test_logging_in_joins_both_baskets(): void
    {
        $user = $this->user();
        [$both, $guest_only] = [$this->product(), $this->product()];
        $own = Basket::create(['user_id' => $user->id]);
        $own->items()->create(['product_id' => $both->id, 'quantity' => 1]);
        $this->addToBasket($both, 2);
        $this->addToBasket($guest_only, 1);

        $this->post('/login', ['email' => $user->email, 'password' => 'correct-password']);

        $this->assertSame([$both->id => 3, $guest_only->id => 1], $own->items()->pluck('quantity', 'product_id')->all());
        $this->assertSame(1, Basket::count());
    }

    public function test_logging_in_without_a_basket_is_fine(): void
    {
        $user = $this->user();

        $this->post('/login', ['email' => $user->email, 'password' => 'correct-password'])->assertRedirect();

        $this->assertNull($user->basket);
    }

    public function test_a_basket_that_has_gone_is_not_claimed(): void
    {
        $user = $this->user();
        $this->addToBasket($this->product());
        Basket::query()->forceDelete();

        $this->post('/login', ['email' => $user->email, 'password' => 'correct-password'])->assertRedirect();

        $this->assertNull($user->basket);
    }

    public function test_the_basket_never_shows_its_token(): void
    {
        $this->assertArrayNotHasKey('token', Basket::create(['token' => 'secret'])->toArray());
    }

    public function test_the_library_is_available_to_views(): void
    {
        $this->assertSame(0, BasketLibrary::count());
        $this->assertFalse(Auth::check());
    }

    public function test_the_basket_item_knows_its_records(): void
    {
        $rate = $this->vatRate(20);
        $this->addToBasket($this->product(['vat_rate_id' => $rate->id]));
        $item = BasketItem::first();

        $this->assertSame([$rate->id, $this->basket()->id], [$item->vatRate->id, $item->basket->id]);
    }
}
