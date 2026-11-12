<?php

namespace MrJohnMain\Nina\Tests\Unit\Helpers;

use MrJohnMain\Nina\Helpers\RegistrationToken;
use MrJohnMain\Nina\Tests\TestCase;

class RegistrationTokenTest extends TestCase
{
    public function test_random_string_has_requested_length_and_uses_expected_alphabet(): void
    {
        $value = RegistrationToken::randomString(32);

        $this->assertSame(32, strlen($value));
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{32}$/', $value);
    }

    public function test_random_string_supports_zero_length(): void
    {
        $this->assertSame('', RegistrationToken::randomString(0));
    }
}
