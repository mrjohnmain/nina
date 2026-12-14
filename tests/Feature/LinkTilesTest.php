<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Models\Image;
use MrJohnMain\Nina\Models\Link;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * Links can have images, and nina::common.embed.link.tiles shows them as a grid
 */
class LinkTilesTest extends FeatureTestCase
{
    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->directory = sys_get_temp_dir().'/nina-link-images-'.uniqid();

        foreach (['upload', 'full', 'archive', 'convert'] as $kind) {
            config(['nina.path.image.'.$kind.'.link' => $this->directory.'/'.$kind]);
            File::ensureDirectoryExists($this->directory.'/'.$kind);
        }
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->directory);

        parent::tearDown();
    }

    private function link(array $attributes = []): Link
    {
        return Link::create($attributes + ['name' => 'Repairs', 'url' => '/page/repairs', 'content' => 'Fixed while you wait', 'active' => true]);
    }

    private function withImage(Link $link): Image
    {
        imagejpeg(imagecreatetruecolor(40, 30), $this->directory.'/upload/spanner.jpg');

        $image = new Image();
        $image->type = 'link';
        $image->new_filename = 'spanner.jpg';
        $link->images()->save($image);

        return $image;
    }

    private function tiles($links = null): string
    {
        return view('nina::common.embed.link.tiles', $links === null ? [] : ['links' => $links])->render();
    }

    public function test_links_have_an_identifier_for_their_images(): void
    {
        $this->assertTrue(Schema::hasColumn('links', 'identifier'));
        $this->assertNotEmpty($this->link()->fresh()->identifier);
    }

    public function test_a_link_keeps_an_image(): void
    {
        $link = $this->link();
        $image = $this->withImage($link);

        $this->assertFileExists($image->fresh()->path());
        $this->get(route('link.image.crop', [$link->identifier, $image->id, 20, 20]))->assertOk()->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_an_inactive_links_images_are_not_shown(): void
    {
        $link = $this->link(['active' => false]);
        $image = $this->withImage($link);

        $this->get(route('link.image.crop', [$link->identifier, $image->id, 20, 20]))->assertForbidden();
    }

    public function test_a_size_already_made_stops_being_served_once_its_link_is_hidden(): void
    {
        $link = $this->link();
        $image = $this->withImage($link);
        $url = route('link.image.crop', [$link->identifier, $image->id, 20, 20]);
        $this->get($url)->assertOk();
        $this->assertSame(1, $image->caches()->count());

        $link->update(['active' => false]);

        $this->get($url)->assertForbidden();
    }

    public function test_a_size_already_made_is_served_from_the_cache(): void
    {
        $link = $this->link();
        $image = $this->withImage($link);
        $url = route('link.image.crop', [$link->identifier, $image->id, 20, 20]);
        $this->get($url)->assertOk();

        $this->get($url)->assertOk()->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_tiles_show_each_active_link_in_order(): void
    {
        $this->link(['name' => 'Second', 'sequence' => 2]);
        $this->link(['name' => 'First', 'sequence' => 1]);
        $this->link(['name' => 'Hidden', 'active' => false]);

        $html = $this->tiles();

        $this->assertMatchesRegularExpression('/First.*Second/s', $html);
        $this->assertStringNotContainsString('Hidden', $html);
    }

    public function test_a_tile_has_its_link_description_and_image(): void
    {
        $link = $this->link();
        $image = $this->withImage($link);

        $html = $this->tiles();

        $this->assertStringContainsString('href="/page/repairs"', $html);
        $this->assertStringContainsString('Fixed while you wait', $html);
        $this->assertStringContainsString(route('link.image.crop', [$link->identifier, $image->id, 600, 450]), $html);
    }

    public function test_a_tile_without_an_image_still_links(): void
    {
        $this->link();

        $this->assertStringContainsString('href="/page/repairs"', $this->tiles());
    }

    public function test_a_tile_can_open_a_new_window(): void
    {
        $this->link(['new_window' => true]);

        $this->assertStringContainsString('target="_blank" rel="noopener"', $this->tiles());
    }

    public function test_a_site_can_choose_which_links_are_tiles(): void
    {
        $this->link(['name' => 'Chosen']);
        $this->link(['name' => 'Left out']);

        $html = $this->tiles(Link::where('name', 'Chosen')->get());

        $this->assertStringContainsString('Chosen', $html);
        $this->assertStringNotContainsString('Left out', $html);
    }

    public function test_the_admin_form_takes_images(): void
    {
        $this->actingAs($this->user(['level' => 2]));

        $sections = collect($this->panel('/admin/link/create')['sections']);

        $this->assertTrue($sections->pluck('fields')->flatten(1)->contains('type', 'images'));
    }

    public function test_the_admin_can_upload_an_image(): void
    {
        $this->actingAs($this->user(['level' => 2]));
        $link = $this->link();

        $this->post('/admin/link/'.$link->identifier.'/image', ['file' => \Illuminate\Http\UploadedFile::fake()->image('spanner.png', 40, 30)])->assertOk();
    }
}
