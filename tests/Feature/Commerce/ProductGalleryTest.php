<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Support\Facades\File;
use MrJohnMain\Nina\Models\Image;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Tests\CommerceTestCase;

/**
 * nina::common.embed.product.gallery, a main photo that each thumbnail can take the place of
 */
class ProductGalleryTest extends CommerceTestCase
{
    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->directory = sys_get_temp_dir().'/nina-gallery-'.uniqid();

        foreach (['upload', 'full', 'archive', 'convert'] as $kind) {
            config(['nina.path.image.'.$kind.'.product' => $this->directory.'/'.$kind]);
            File::ensureDirectoryExists($this->directory.'/'.$kind);
        }
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->directory);

        parent::tearDown();
    }

    private function withPictures(Product $product, int $count): array
    {
        return collect(range(1, $count))->map(function ($number) use ($product) {
            imagejpeg(imagecreatetruecolor(40, 30), $this->directory.'/upload/photo-'.$number.'.jpg');
            $image = new Image();
            $image->type = 'product';
            $image->new_filename = 'photo-'.$number.'.jpg';
            $product->images()->save($image);

            return $image;
        })->all();
    }

    private function gallery(Product $product): string
    {
        return view('nina::common.embed.product.gallery', ['product' => $product])->render();
    }

    public function test_the_main_photo_comes_in_several_sizes(): void
    {
        $product = $this->product();
        [$image] = $this->withPictures($product, 1);

        $html = $this->gallery($product);

        $this->assertStringContainsString(route('product.image.width', [$product->id, $image->id, 600]).' 600w', $html);
        $this->assertStringContainsString(route('product.image.width', [$product->id, $image->id, 1400]).' 1400w', $html);
        $this->assertStringContainsString('href="'.route('product.image.full', [$product->id, $image->id]).'"', $html);
    }

    public function test_the_main_photo_zooms_to_its_full_size(): void
    {
        $product = $this->product();
        [$image] = $this->withPictures($product, 1);

        $this->assertStringContainsString('class="product-gallery-main zoom" data-url="'.route('product.image.full', [$product->id, $image->id]).'"', $this->gallery($product));
    }

    public function test_each_thumbnail_knows_its_full_size_for_zooming(): void
    {
        $product = $this->product();
        [, $second] = $this->withPictures($product, 2);

        $this->assertStringContainsString('href="'.route('product.image.full', [$product->id, $second->id]).'"', $this->gallery($product));
    }

    public function test_one_photo_has_no_thumbnails(): void
    {
        $product = $this->product();
        $this->withPictures($product, 1);

        $this->assertStringNotContainsString('product-gallery-thumb', $this->gallery($product));
    }

    public function test_each_photo_has_a_thumbnail_that_says_what_it_shows(): void
    {
        $product = $this->product(['name' => 'Hat']);
        [, $second] = $this->withPictures($product, 3);

        $html = $this->gallery($product);

        $this->assertSame(3, substr_count($html, 'class="product-gallery-thumb"'));
        $this->assertStringContainsString(route('product.image.thumbnail', [$product->id, $second->id]), $html);
        $this->assertStringContainsString('data-src="'.route('product.image.width', [$product->id, $second->id, 1000]).'"', $html);
        $this->assertStringContainsString('alt="Hat, photo 2 of 3"', $html);
        $this->assertSame(1, substr_count($html, 'aria-current="true"'));
    }

    public function test_a_product_without_photos_has_no_gallery(): void
    {
        $this->assertSame('', trim($this->gallery($this->product())));
    }
}
