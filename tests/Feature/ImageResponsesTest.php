<?php

namespace MrJohnMain\Nina\Tests\Feature;

use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * Images go back as responses, through the middleware, rather than being printed before the script stops
 */
class ImageResponsesTest extends FeatureTestCase
{
    public function test_a_product_without_a_picture_has_a_stand_in_thumbnail(): void
    {
        $product = Product::create(['name' => 'Hat', 'reference' => 'hat', 'cost' => 10, 'active' => true]);

        $this->get(route('product.thumbnail', $product->id))->assertOk()->assertHeader('Content-Type', 'image/png');
    }

    public function test_a_hidden_products_thumbnail_is_refused(): void
    {
        $product = Product::create(['name' => 'Hat', 'reference' => 'hat', 'cost' => 10, 'active' => false]);

        $this->get(route('product.thumbnail', $product->id))->assertForbidden();
    }
}
