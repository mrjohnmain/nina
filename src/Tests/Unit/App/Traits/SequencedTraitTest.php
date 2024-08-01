<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Models\Page;
use Illuminate\Database\Eloquent\Model;

class SequencedTraitTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Page::truncate();

        Page::create(['name' => '1 test', 'reference' => 123, 'sequence' => 1]);
        Page::create(['name' => '3 test', 'reference' => 234, 'sequence' => 3]);
        Page::create(['name' => '2 test', 'reference' => 345, 'sequence' => 2]);
    }

    public function testUnordered()
    {
        $this->assertEquals(Page::pluck('name')->all(), ['1 test', '3 test', '2 test']);
    }

    public function testOrdered()
    {
        $this->assertEquals(Page::sequenced()->pluck('name')->all(), ['1 test', '2 test', '3 test']);
    }
}