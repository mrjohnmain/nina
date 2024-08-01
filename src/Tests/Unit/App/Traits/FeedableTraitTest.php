<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Feedable;
use Illuminate\Database\Eloquent\Model;

class TestFeedable extends Model
{
    use Feedable;
}

class FeedableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestFeedable();
    }
}