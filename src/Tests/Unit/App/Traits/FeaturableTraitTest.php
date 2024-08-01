<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Featurable;
use Illuminate\Database\Eloquent\Model;

class TestFeaturable extends Model
{
    use Featurable;
}

class FeaturableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestFeaturable();
    }
}