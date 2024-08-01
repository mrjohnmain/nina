<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Imageable;
use Illuminate\Database\Eloquent\Model;

class TestImageable extends Model
{
    use Imageable;
}

class ImageableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestImageable();
    }
}