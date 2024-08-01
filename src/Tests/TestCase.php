<?php
namespace MrJohnMain\Nina\Tests;

use MrJohnMain\Nina\Tests\Concerns\HasUser;
use MrJohnMain\Nina\Tests\Concerns\HasTestDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use HasTestDatabase;
    use HasUser;
}
