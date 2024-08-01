<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Fileable;
use Illuminate\Database\Eloquent\Model;

class TestFileable extends Model
{
    use Fileable;
}

class FileableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestFileable();
    }
}