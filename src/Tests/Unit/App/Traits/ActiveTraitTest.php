<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Models\Article;

class ActiveTraitTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Article::truncate();

        Article::create(['name' => 'test 1', 'reference' => 123, 'active' => true]);
        Article::create(['name' => 'test 2', 'reference' => 234, 'active' => true]);
        Article::create(['name' => 'test 3', 'reference' => 345, 'active' => false]);
    }

    public function testActive()
    {
        $this->assertEquals(2, Article::active()->count());
    }

    public function testInactive()
    {
        $this->assertEquals(1, Article::inactive()->count());
    }
}