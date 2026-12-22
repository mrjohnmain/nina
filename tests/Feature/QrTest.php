<?php

namespace MrJohnMain\Nina\Tests\Feature;

use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class QrTest extends FeatureTestCase
{
    public function test_an_author_can_make_a_code_with_every_option(): void
    {
        $author = User::forceCreate(['name' => 'Author', 'email' => 'qr@example.invalid', 'password' => 'x', 'level' => 1, 'active' => true]);

        $response = $this->actingAs($author)->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)
            ->post('/admin/qr', ['url' => 'https://example.com', 'style' => 'round', 'eye' => 'circle', 'gradient' => 1, 'logo' => 1]);

        $response->assertOk()->assertHeader('Content-type', 'image/png');
        $this->assertStringStartsWith("\x89PNG", $response->getContent());
    }
}
