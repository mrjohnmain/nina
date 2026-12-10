<?php

namespace MrJohnMain\Nina\Tests\Unit\Localisation;

use MrJohnMain\Nina\Localisation\Currency;
use MrJohnMain\Nina\Tests\TestCase;

class CurrencyTest extends TestCase
{
    public function test_it_formats_a_cost_to_two_decimal_places(): void
    {
        $this->assertSame('12.50', (new Currency())->format(12.5));
        $this->assertSame('1,234.56', (new Currency())->format(1234.56));
        $this->assertSame('0.00', (new Currency())->format(0));
    }
}
