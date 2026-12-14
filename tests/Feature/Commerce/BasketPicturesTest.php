<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Support\Facades\File;
use MrJohnMain\Nina\Models\Image;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Tests\CommerceTestCase;

/**
 * Each line of the basket has a small picture of what it is
 */
class BasketPicturesTest extends CommerceTestCase
{
    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->directory = sys_get_temp_dir().'/nina-basket-images-'.uniqid();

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

    private function withPicture(Product $product): Image
    {
        imagejpeg(imagecreatetruecolor(40, 30), $this->directory.'/upload/hat.jpg');

        $image = new Image();
        $image->type = 'product';
        $image->new_filename = 'hat.jpg';
        $product->images()->save($image);

        return $image;
    }

    public function test_a_line_shows_its_products_picture(): void
    {
        $product = $this->product();
        $image = $this->withPicture($product);
        $this->addToBasket($product);

        $this->get('/basket')->assertSee(route('product.image.crop', [$product->id, $image->id, 160, 120]), false);
    }

    public function test_the_checkout_summary_shows_each_products_picture(): void
    {
        $product = $this->product();
        $image = $this->withPicture($product);
        $this->addToBasket($product);

        $this->get('/checkout')->assertSee(route('product.image.crop', [$product->id, $image->id, 80, 60]), false);
    }

    public function test_the_checkout_summary_lists_options_under_the_name(): void
    {
        $product = $this->product(['name' => 'Hat']);
        $large = $this->option($product);
        $this->addToBasket($product, 1, $large);

        $this->get('/checkout')->assertSeeInOrder(['checkout-summary-name">Hat', 'Size: Large'], false)->assertDontSee(' × ');
    }

    public function test_a_line_without_a_picture_still_has_its_name(): void
    {
        $this->addToBasket($this->product(['name' => 'Plain hat']));

        $this->get('/basket')->assertSee('Plain hat')->assertDontSee('basket-item-image" src', false);
    }

    public function test_a_line_whose_product_is_now_hidden_has_no_picture(): void
    {
        $product = $this->product();
        $this->withPicture($product);
        $this->addToBasket($product);
        $product->update(['active' => false]);

        $this->get('/basket')->assertDontSee('/crop/160/120', false);
    }
}
