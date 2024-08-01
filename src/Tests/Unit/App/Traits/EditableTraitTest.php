<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Editable;
use Illuminate\Database\Eloquent\Model;

class TestEditable extends Model
{
    use Editable;
}

class EditableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestEditable();
    }
}