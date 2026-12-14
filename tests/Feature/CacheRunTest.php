<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Models\Page;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * php artisan cache:run, on a site that only has the tables for the components it uses
 */
class CacheRunTest extends FeatureTestCase
{
    public function test_it_leaves_alone_the_tables_of_components_that_are_off(): void
    {
        config(['nina.components.article' => false]);
        Schema::drop('articles');

        $this->artisan('cache:run')->assertExitCode(0);
    }

    public function test_it_still_recaches_the_components_that_are_on(): void
    {
        $page = Page::create(['name' => 'About', 'reference' => 'about', 'active' => true]);
        Page::whereKey($page->id)->update(['registered_only' => true]);

        $this->artisan('cache:run')->assertExitCode(0);

        $this->assertFalse((bool) $page->fresh()->registered_only);
    }
}
