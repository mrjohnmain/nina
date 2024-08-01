<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Referenceable;
use Illuminate\Database\Eloquent\Model;

class TestReferenceable extends Model
{
    use Referenceable;
}

class ReferenceableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestReferenceable();
    }
}