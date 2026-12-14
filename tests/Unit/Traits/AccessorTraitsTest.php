<?php

namespace MrJohnMain\Nina\Tests\Unit\Traits;

use Illuminate\Database\Eloquent\Model;
use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Traits\Contentable;
use MrJohnMain\Nina\Traits\File;

class ContentFixture extends Model
{
    use Contentable;

    protected $guarded = [];
    public $timestamps = false;
}

class FileFixture extends Model
{
    use File;

    protected $guarded = [];
    public $timestamps = false;
}

class AccessorTraitsTest extends TestCase
{
    public function test_contentable_parses_content_and_falls_back_to_abstract(): void
    {
        $record = new ContentFixture([
            'content' => '**Main content**',
            'abstract' => "''Summary''",
            'content_2' => '**Secondary**',
        ]);

        $this->assertSame('<strong>Main content</strong>', $record->content_parsed);
        $this->assertSame('<strong>Main content</strong>', $record->content_1_parsed);
        $this->assertSame('<strong>Secondary</strong>', $record->content_2_parsed);
        $this->assertSame('<i>Summary</i>', $record->abstract_parsed);
        $this->assertSame('<strong>Main content</strong>', $record->content_parsed_slim);
    }

    public function test_each_section_has_a_slim_version_without_added_line_breaks(): void
    {
        $record = new ContentFixture([
            'content' => "<p>One</p>\n<p>Two</p>",
            'content_2' => "<table>\n<tr><td>£30</td></tr>\n</table>",
        ]);

        $this->assertStringContainsString('<td>£30</td>', $record->content_2_parsed_slim);
        $this->assertStringNotContainsString('<br', $record->content_2_parsed_slim);
        $this->assertSame($record->content_parsed_slim, $record->content_3_parsed_slim);
        $this->assertSame($record->content_parsed_slim, $record->content_4_parsed_slim);
        $this->assertStringContainsString('<br', (new ContentFixture(['content_2' => "Line one\nLine two"]))->content_2_parsed);
    }

    public function test_file_trait_builds_paths_and_strips_the_numeric_prefix(): void
    {
        $record = new FileFixture(['filename' => '123_original-document.pdf']);

        $this->assertSame('original-document.pdf', $record->clean_filename);
        $this->assertSame(storage_path('123_original-document.pdf'), $record->path);
        $this->assertFalse((new FileFixture())->path);
        $this->assertFalse((new FileFixture())->clean_filename);
    }
}
