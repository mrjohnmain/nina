<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Mediable;
use Illuminate\Database\Eloquent\Model;

class TestMediable extends Model
{
    use Mediable;
}

class MediableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestMediable();
    }
}