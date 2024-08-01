<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Parameterable;
use Illuminate\Database\Eloquent\Model;

class TestParameterable extends Model
{
    use Parameterable;
}

class ParameterableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestParameterable();
    }
}