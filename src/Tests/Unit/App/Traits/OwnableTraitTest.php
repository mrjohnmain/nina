<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Ownable;
use Illuminate\Database\Eloquent\Model;

class TestOwnable extends Model
{
    use Ownable;
}

class OwnableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestOwnable();
    }
}