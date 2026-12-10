<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Library\Information;
use MrJohnMain\Nina\Library\Setting;
use MrJohnMain\Nina\Library\Text;
use MrJohnMain\Nina\Models\Category;
use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class PerformanceTest extends FeatureTestCase
{
    private function queries(callable $callback): int
    {
        DB::enableQueryLog();
        DB::flushQueryLog();
        $callback();
        $count = count(DB::getQueryLog());
        DB::disableQueryLog();

        return $count;
    }

    public function test_reading_many_settings_takes_one_query(): void
    {
        \MrJohnMain\Nina\Models\Setting::create(['key' => 'one', 'value' => '1']);
        \MrJohnMain\Nina\Models\Setting::create(['key' => 'two', 'value' => '2']);

        $this->assertSame(1, $this->queries(function () {
            Setting::get('one');
            Setting::get('two');
            Setting::get('missing');
        }));
    }

    public function test_settings_return_their_values(): void
    {
        \MrJohnMain\Nina\Models\Setting::create(['key' => 'one', 'value' => 'first']);

        $this->assertSame(['first', false], [Setting::get('one'), Setting::get('missing')]);
    }

    public function test_reading_many_text_blocks_takes_one_query(): void
    {
        \MrJohnMain\Nina\Models\Text::create(['reference' => 'a', 'name' => 'A', 'content' => 'First', 'active' => true]);
        \MrJohnMain\Nina\Models\Text::create(['reference' => 'b', 'name' => 'B', 'content' => 'Second', 'active' => true]);

        $this->assertSame(1, $this->queries(function () {
            Text::embed('a');
            Text::embed('b');
            Text::title('a');
            Text::embed('missing');
        }));
    }

    public function test_inactive_text_is_not_shown(): void
    {
        \MrJohnMain\Nina\Models\Text::create(['reference' => 'off', 'name' => 'Off', 'content' => 'Hidden', 'active' => false]);

        $this->assertSame('', Text::embed('off'));
    }

    public function test_reading_much_information_takes_one_query(): void
    {
        \MrJohnMain\Nina\Models\Information::create(['reference' => 'a', 'name' => 'A', 'content' => 'First', 'active' => true]);

        $this->assertSame(1, $this->queries(function () {
            Information::get('a');
            Information::get('missing', 'fallback');
            Information::embed('a');
        }));
    }

    public function test_a_records_first_image_is_only_fetched_once(): void
    {
        $post = Post::create(['name' => 'Post', 'active' => true]);

        $this->assertSame(1, $this->queries(function () use ($post) {
            $post->image;
            $post->image;
            $post->image;
        }));
    }

    public function test_a_records_category_is_only_fetched_once(): void
    {
        $post = Post::create(['name' => 'Post', 'reference' => 'post', 'active' => true]);

        $this->assertSame(1, $this->queries(function () use ($post) {
            $post->category;
            $post->path;
            $post->category_hierarchy;
        }));
    }

    public function test_a_categorys_parents_are_only_fetched_once(): void
    {
        $parent = Category::create(['name' => 'Parent', 'reference' => 'parent', 'active' => true]);
        $child = Category::create(['name' => 'Child', 'reference' => 'child', 'active' => true, 'parent_id' => $parent->id])->fresh();

        $this->assertSame(1, $this->queries(function () use ($child) {
            $child->parents;
            $child->path;
            $child->has_registered_parent;
        }));
    }

    public function test_feeds_are_limited_to_recent_items(): void
    {
        config(['nina.feed.items' => 2]);
        foreach (range(1, 3) as $index) {
            Post::create(['name' => 'Post '.$index, 'active' => true, 'published_at' => now()->subDays($index)]);
        }

        $this->assertSame(['Post 1', 'Post 2'], Post::feedItems()->pluck('name')->all());
    }

    public function test_feed_items_load_their_authors_up_front(): void
    {
        $post = Post::create(['name' => 'Post', 'active' => true, 'published_at' => now()->subDay(), 'user_id' => $this->user()->id]);

        $this->assertTrue(Post::feedItems()->first()->relationLoaded('user'));
    }

    public function test_duplicate_parameters_cannot_be_stored(): void
    {
        $user = $this->user();
        $user->setParameter('limit', 1);

        $this->expectException(\Illuminate\Database\QueryException::class);

        DB::table('parameters')->insert(['parent_type' => $user->getMorphClass(), 'parent_id' => $user->id, 'key' => 'limit']);
    }

    public function test_setting_a_parameter_twice_keeps_one_row(): void
    {
        $user = $this->user();
        $user->setParameter('limit', 1);
        $user->setParameter('limit', 2);

        $this->assertSame(1, $user->parameters()->count());
    }

    public function test_lookup_columns_are_indexed(): void
    {
        $this->assertTrue(Schema::hasIndex('galleries', ['reference']));
    }

    public function test_counter_columns_are_not_indexed(): void
    {
        $this->assertFalse(Schema::hasIndex('categories', ['registered_live_post_count']));
    }

    public function test_a_duplicate_category_link_cannot_be_stored(): void
    {
        $category = Category::create(['name' => 'One', 'reference' => 'one', 'active' => true]);
        $post = Post::create(['name' => 'Post', 'active' => true]);
        $post->categories()->attach($category);

        $this->expectException(\Illuminate\Database\QueryException::class);

        $post->categories()->attach($category);
    }
}
