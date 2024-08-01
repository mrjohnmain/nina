<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Models\Article;

class IdentifiableTraitTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->test_identifier = Article::create(['name' => 'test 1', 'reference' => 'test-1', 'identifier' => '123']);
        $this->test_no_identifier = Article::create(['name' => 'test 2', 'reference' => 'test-2']);
    }

    public function testReturnsIdentifierIfExists()
    {
        $this->assertEquals(123, $this->test_identifier->identifier);
    }

    public function testReturnsTempIdentifierIfNotSet()
    {
        $temp_id = $this->test_no_identifier->identifier;
        $pattern = '/^\d{14}-\d{0,3}$/';

        $this->assertMatchesRegularExpression($pattern, $temp_id);
    }

    public function testFindByIdentifier()
    {
        $this->assertNotNull(Article::findByIdentifier('123'));
    }
}