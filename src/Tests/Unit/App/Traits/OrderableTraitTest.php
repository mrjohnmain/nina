<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Models\Product;

class OrderableTraitTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Product::truncate();

        Product::create(['name' => '1 test', 'reference' => 123]);
        Product::create(['name' => '3 test', 'reference' => 234]);
        Product::create(['name' => '2 test', 'reference' => 345]);
    }

    public function testUnordered()
    {
        $this->assertEquals(Product::pluck('name')->all(), ['1 test', '3 test', '2 test']);
    }

    public function testOrdered()
    {
        $this->assertEquals(Product::ordered()->pluck('name')->all(), ['1 test', '2 test', '3 test']);
    }
}