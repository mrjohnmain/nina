<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use MrJohnMain\Nina\Tests\CommerceTestCase;

/**
 * Something there is only one of, such as a second-hand bike, is never asked how many
 */
class OneOfAKindTest extends CommerceTestCase
{
    public function test_the_product_page_does_not_ask_how_many_of_the_last_one(): void
    {
        $bike = $this->product(['name' => 'Bike', 'quantity' => 1]);

        $this->get('/product/'.$bike->reference)
            ->assertSee('<input type="hidden" name="quantity" value="1">', false)
            ->assertDontSee('id="buy-quantity-'.$bike->id.'"', false);
    }

    public function test_the_product_page_asks_how_many_when_there_are_more(): void
    {
        $hat = $this->product(['quantity' => 5]);

        $this->get('/product/'.$hat->reference)->assertSee('id="buy-quantity-'.$hat->id.'"', false);
    }

    public function test_the_basket_does_not_offer_to_change_how_many_of_the_last_one(): void
    {
        $this->addToBasket($this->product(['name' => 'Bike', 'quantity' => 1]));

        $this->get('/basket')->assertSee('basket-item-quantity">1<', false)->assertDontSee('basket-quantity', false);
    }

    public function test_the_last_one_cannot_be_bought_twice(): void
    {
        $bike = $this->product(['name' => 'Bike', 'quantity' => 1]);
        $this->addToBasket($bike);

        $this->addToBasket($bike)->assertSessionHas('error', 'There is only 1 of Bike left.');
    }
}
