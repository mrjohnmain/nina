<?php

namespace MrJohnMain\Nina\Tests\Feature;

use MrJohnMain\Nina\Models\Category;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * Listings follow nina.display.{type}.pagination
 */
class ListingPaginationTest extends FeatureTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $category = Category::create(['name' => 'Hats', 'reference' => 'hats', 'product' => true, 'active' => true]);

        foreach (['Oldest' => 3, 'Middle' => 2, 'Newest' => 1] as $name => $days) {
            $product = Product::create(['name' => $name, 'reference' => strtolower($name), 'cost' => 10, 'active' => true, 'published_at' => now()->subDays($days)]);
            $product->categories()->sync([$category->id]);
        }

        $this->artisan('cache:run');
        config(['nina.display.product.pagination' => ['per-page' => 2, 'order' => 'date']]);
    }

    public function test_the_products_page_shows_as_many_as_it_is_told(): void
    {
        $this->get('/product')->assertOk()->assertSee('Newest')->assertSee('Middle')->assertDontSee('Oldest');
    }

    public function test_the_products_page_is_in_the_order_it_is_told(): void
    {
        $this->get('/product')->assertSeeInOrder(['Newest', 'Middle']);
    }

    public function test_a_category_shows_as_many_as_it_is_told_in_the_same_order(): void
    {
        $this->get('/product/category/hats')->assertOk()->assertSeeInOrder(['Newest', 'Middle'])->assertDontSee('Oldest');
    }

    public function test_the_next_page_has_the_rest(): void
    {
        $this->get('/product?page=2')->assertSee('Oldest')->assertDontSee('Newest');
    }
}
