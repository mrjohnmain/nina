<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Purchasable;
use Illuminate\Database\Eloquent\Model;

class TestPurchasable extends Model
{
    use Purchasable;
}

class PurchasableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestPurchasable();
    }
}