<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Models\ProductAttributeType;
use Illuminate\Database\Eloquent\Model;

class HighlightableTraitTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        ProductAttributeType::truncate();

        ProductAttributeType::create(['name' => 'test attribute 1', 'reference' => 123, 'highlight' => true]);
        ProductAttributeType::create(['name' => 'test attribute 2', 'reference' => 234, 'highlight' => true]);
        ProductAttributeType::create(['name' => 'test attribute 3', 'reference' => 345, 'highlight' => false]);
    }

    public function testHighlighted()
    {
        $this->assertEquals(2, ProductAttributeType::highlighted()->count());
    }

    public function testUnhighlighted()
    {
        $this->assertEquals(1, ProductAttributeType::unhighlighted()->count());
    }
}