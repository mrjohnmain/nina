<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Paginatable;
use Illuminate\Database\Eloquent\Model;

class TestPaginatable extends Model
{
    use Paginatable;
}

class PaginatableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestPaginatable();
    }
}