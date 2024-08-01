<?php
namespace MrJohnMain\Nina\Tests\Unit\App\Traits;

use MrJohnMain\Nina\Models\Page;
use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Models\Article;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Tests\TestCase;

class CollatoralTraitTest extends TestCase
{
    protected $article;
    protected $product;
    protected $page;
    protected $post;

    protected function setUp(): void
    {
        parent::setUp();

        Article::truncate();
        Product::truncate();
        Page::truncate();
        Post::truncate();

        $this->article = Article::create(['name' => 'test 1', 'reference' => 123, 'registered_only' => false, 'published_at' => now()->subDay(), 'active' => true]);
        $this->product = Product::create(['name' => 'test 3', 'reference' => 345, 'registered_only' => true, 'active' => false]);
        $this->page = Page::create(['name' => 'test 2', 'reference' => 234, 'registered_only' => true, 'active' => true]);
        $this->post = Post::create(['name' => 'test 4', 'reference' => 345, 'registered_only' => false, 'active' => false]);


        Article::create(['name' => 'test 5', 'reference' => 1234, 'registered_only' => true, 'published_at' => now()->subDay(), 'active' => true]);
        Article::create(['name' => 'test 6', 'reference' => 1235, 'registered_only' => true, 'published_at' => now()->subWeek(), 'active' => true]);
        Article::create(['name' => 'test 7', 'reference' => 1236, 'registered_only' => true, 'published_at' => now()->addDay(), 'active' => true]);
    }

    public function testIsArticle()
    {
        $this->assertTrue($this->article->isArticle());
        $this->assertFalse($this->product->isArticle());
        $this->assertFalse($this->page->isArticle());
        $this->assertFalse($this->post->isArticle());
    }

    public function testIsProduct()
    {
        $this->assertFalse($this->article->isProduct());
        $this->assertTrue($this->product->isProduct());
        $this->assertFalse($this->page->isProduct());
        $this->assertFalse($this->post->isProduct());
    }

    public function testIsPage()
    {
        $this->assertFalse($this->article->isPage());
        $this->assertFalse($this->product->isPage());
        $this->assertTrue($this->page->isPage());
        $this->assertFalse($this->post->isPage());
    }

    public function testIsPost()
    {
        $this->assertFalse($this->article->isPost());
        $this->assertFalse($this->product->isPost());
        $this->assertFalse($this->page->isPost());
        $this->assertTrue($this->post->isPost());
    }

    public function testVisible()
    {
        $this->assertEquals(1, Article::visible()->count());
    }

    public function testRegistered()
    {
        $this->assertEquals(2, Article::registered()->count());
    }

    public function testUnregistered()
    {
        $this->assertEquals(1, Article::unregistered()->count());
    }

    public function testLive()
    {
        $this->assertEquals(3, Article::live()->count());
    }

    public function testNotLive()
    {
        $this->assertEquals(1, Article::notLive()->count());
    }
}