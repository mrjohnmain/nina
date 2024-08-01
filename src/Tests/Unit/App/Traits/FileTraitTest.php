<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Tests\TestCase;
use Illuminate\Database\Eloquent\Model;
use MrJohnMain\Nina\Traits\File as FileTrait;
use MrJohnMain\Nina\Traits\Identifiable;

class TestFile extends Model
{
    use FileTrait;

    public string $filename = '123_filename.txt';
}

class FileTraitTest extends TestCase
{
    protected $test_class;

    protected function setUp(): void
    {
        parent::setUp();

        $this->test_class = new TestFile();
    }

    public function testGetCleanFilenameAttribute()
    {
        $this->assertEquals('filename.txt', $this->test_class->getCleanFilenameAttribute());
    }

    public function testReturnsPath()
    {
        $this->assertEquals(storage_path() . '/123_filename.txt', $this->test_class->getPathAttribute());
    }
}