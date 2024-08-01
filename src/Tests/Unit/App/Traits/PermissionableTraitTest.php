<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Permissionable;
use Illuminate\Database\Eloquent\Model;

class TestPermissionable extends Model
{
    use Permissionable;
}

class PermissionableTraitTest extends TestCase
{
    private $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestPermissionable();
    }
}