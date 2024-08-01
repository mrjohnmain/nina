<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Super;
use Illuminate\Database\Eloquent\Model;

class TestSuper extends Model
{
    use Super;
}

class SuperTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestSuper();
    }
}