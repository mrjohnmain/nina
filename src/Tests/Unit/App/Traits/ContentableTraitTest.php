<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Contentable;
use Illuminate\Database\Eloquent\Model;

class TestContentable extends Model
{
    use Contentable;
}

class ContentableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestContentable();
    }
}