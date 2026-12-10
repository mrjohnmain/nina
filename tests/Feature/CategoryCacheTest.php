<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\DB;
use MrJohnMain\Nina\Models\Category;
use MrJohnMain\Nina\Models\Page;
use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class CategoryCacheTest extends FeatureTestCase
{
    private function category(string $name, ?Category $parent = null, array $values = []): Category
    {
        return Category::create(array_merge(['name' => $name, 'reference' => strtolower($name), 'active' => true, 'product' => true, 'post' => true, 'article' => true, 'parent_id' => $parent?->id], $values));
    }

    private function product(string $name = 'Thing', array $values = []): Product
    {
        return Product::create(array_merge(['name' => $name, 'active' => true, 'published_at' => now()->subDay()], $values));
    }

    public function test_a_parent_counts_products_attached_to_its_children(): void
    {
        $parent = $this->category('Parent');
        $child = $this->category('Child', $parent);
        $child->products()->attach($this->product());

        $child->cache();

        $this->assertSame(1, (int) $parent->fresh()->product_count);
    }

    public function test_a_product_attached_at_two_levels_counts_once(): void
    {
        $parent = $this->category('Parent');
        $child = $this->category('Child', $parent);
        $product = $this->product();
        $parent->products()->attach($product);
        $child->products()->attach($product);

        $child->cache();

        $this->assertSame(1, (int) $parent->fresh()->product_count);
    }

    public function test_counts_separate_live_from_hidden(): void
    {
        $category = $this->category('Parent');
        $category->products()->attach($this->product('Live'));
        $category->products()->attach($this->product('Off', ['active' => false]));

        $category->cache();

        $this->assertSame([2, 1, 1], [(int) $category->fresh()->product_count, (int) $category->fresh()->registered_live_product_count, (int) $category->fresh()->unregistered_live_product_count]);
    }

    public function test_deleting_a_product_updates_the_counts(): void
    {
        $category = $this->category('Parent');
        $product = $this->product();
        $category->products()->attach($product);
        $category->cache();

        $product->delete();

        $this->assertSame(0, (int) $category->fresh()->product_count);
    }

    public function test_changing_a_products_status_updates_the_counts(): void
    {
        $category = $this->category('Parent');
        $product = $this->product();
        $category->products()->attach($product);
        $category->cache();

        $product->update(['active' => false]);

        $this->assertSame(0, (int) $category->fresh()->registered_live_product_count);
    }

    public function test_deleting_a_child_updates_its_parents_counts(): void
    {
        $parent = $this->category('Parent');
        $child = $this->category('Child', $parent);
        $child->products()->attach($this->product());
        $child->cache();

        $child->delete();

        $this->assertSame(0, (int) $parent->fresh()->product_count);
    }

    public function test_a_hierarchy_query_has_no_duplicates(): void
    {
        $parent = $this->category('Parent');
        $child = $this->category('Child', $parent);
        $product = $this->product();
        $parent->products()->attach($product);
        $child->products()->attach($product);

        $this->assertSame(1, $parent->recordsHierarchy('product')->count());
    }

    public function test_marking_a_category_registered_hides_its_products_immediately(): void
    {
        $category = $this->category('Parent');
        $product = $this->product();
        $category->products()->attach($product);

        $category->update(['registered' => true]);

        $this->assertTrue((bool) $product->fresh()->registered_only);
    }

    public function test_marking_a_parent_registered_hides_products_in_its_children(): void
    {
        $parent = $this->category('Parent');
        $child = $this->category('Child', $parent);
        $product = $this->product();
        $child->products()->attach($product);

        $parent->update(['registered' => true]);

        $this->assertTrue((bool) $product->fresh()->registered_only);
    }

    public function test_unmarking_a_category_shows_its_products_again(): void
    {
        $category = $this->category('Parent', null, ['registered' => true]);
        $product = $this->product();
        $category->products()->attach($product);
        $category->cache();

        $category->update(['registered' => false]);

        $this->assertFalse((bool) $product->fresh()->registered_only);
    }

    public function test_a_product_marked_registered_itself_stays_hidden(): void
    {
        $category = $this->category('Parent', null, ['registered' => true]);
        $product = $this->product('Own', ['registered' => true]);
        $category->products()->attach($product);
        $category->cache();

        $category->update(['registered' => false]);

        $this->assertTrue((bool) $product->fresh()->registered_only);
    }

    public function test_a_product_in_public_and_registered_categories_is_hidden(): void
    {
        $public = $this->category('Public');
        $restricted = $this->category('Restricted', null, ['registered' => true]);
        $product = $this->product();
        $public->products()->attach($product);
        $restricted->products()->attach($product);

        $product->save();

        $this->assertTrue($product->fresh()->isRegisteredOnly());
    }

    public function test_guests_cannot_see_a_product_once_its_category_is_registered(): void
    {
        $category = $this->category('Parent');
        $product = $this->product();
        $category->products()->attach($product);

        $category->update(['registered' => true]);

        $this->assertSame(0, Product::visible()->count());
    }

    public function test_saving_a_record_refreshes_its_own_flag(): void
    {
        $post = Post::create(['name' => 'Post', 'active' => true, 'published_at' => now()->subDay()]);

        $post->update(['registered' => true]);

        $this->assertTrue((bool) $post->fresh()->registered_only);
    }

    public function test_saving_a_page_refreshes_its_own_flag(): void
    {
        $page = Page::create(['name' => 'Page', 'active' => true, 'published_at' => now()->subDay()]);

        $page->update(['registered' => true]);

        $this->assertTrue((bool) $page->fresh()->registered_only);
    }

    public function test_scope_and_attribute_agree_about_a_record_with_no_date(): void
    {
        $product = $this->product('Undated', ['published_at' => null]);

        $this->assertSame((bool) $product->live, Product::live()->whereKey($product->id)->exists());
    }

    public function test_scope_and_attribute_agree_about_a_future_record(): void
    {
        $product = $this->product('Future', ['published_at' => now()->addDay()]);

        $this->assertSame((bool) $product->live, Product::live()->whereKey($product->id)->exists());
    }

    public function test_a_category_cannot_become_its_own_ancestor(): void
    {
        $parent = $this->category('Parent');
        $child = $this->category('Child', $parent);

        $parent->parent_id = $child->id;

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $parent->save();
    }

    public function test_a_cycle_already_in_the_data_cannot_hang_a_page(): void
    {
        $parent = $this->category('Parent');
        $child = $this->category('Child', $parent);
        DB::table('categories')->where('id', $parent->id)->update(['parent_id' => $child->id]);

        $this->assertCount(1, $child->fresh()->parents);
    }

    public function test_recaching_a_tree_does_not_scale_badly(): void
    {
        $parent = $this->category('Parent');
        foreach (range(1, 5) as $index) {
            $this->category('Child'.$index, $parent)->products()->attach($this->product('P'.$index));
        }

        DB::enableQueryLog();
        $parent->cache();
        $queries = count(DB::getQueryLog());
        DB::disableQueryLog();

        $categories = 6;
        $queriesPerCategoryAtMost = 8;
        $this->assertLessThan($categories * $queriesPerCategoryAtMost, $queries);
    }
}
