<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Categorisable;
use Illuminate\Database\Eloquent\Model;

class TestCategorisable extends Model
{
    use Categorisable;
}

class CategorisableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestCategorisable();
    }
}