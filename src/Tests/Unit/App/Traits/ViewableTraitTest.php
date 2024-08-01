<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Viewable;
use Illuminate\Database\Eloquent\Model;

class TestViewable extends Model
{
    use Viewable;
}

class ViewableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestViewable();
    }
}