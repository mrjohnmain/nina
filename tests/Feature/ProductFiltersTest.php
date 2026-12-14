<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\File;
use MrJohnMain\Nina\Models\Category;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * Product fields marked "filter": true in nina.json narrow down listings, through filter[...] in the address
 */
class ProductFiltersTest extends FeatureTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        File::put(base_path('nina.json'), json_encode(['parameters' => ['product' => [
            'style' => ['name' => 'Type', 'type' => 'select', 'options' => ['road' => 'Road', 'mountain' => 'Mountain', 'hybrid' => 'Hybrid'], 'filter' => true],
            'gears' => ['name' => 'Gears', 'type' => 'number', 'filter' => true],
            'colour' => ['name' => 'Colour', 'type' => 'text'],
            'maker' => ['name' => 'Maker', 'type' => 'text', 'filter' => true],
        ]]]));
        clearstatcache();

        $category = Category::create(['name' => 'Bikes', 'reference' => 'bikes', 'product' => true, 'active' => true]);

        foreach ([['Swift', 'road', 21, true], ['Climber', 'mountain', 21, true], ['Commuter', 'road', 7, true], ['Hidden', 'hybrid', 3, false]] as [$name, $style, $gears, $active]) {
            $product = Product::create(['name' => $name, 'reference' => strtolower($name), 'cost' => 100, 'active' => $active]);
            $product->setParameter('style', $style);
            $product->setParameter('gears', $gears);
            $product->setParameter('colour', 'red');
            $product->setParameter('maker', 'Raleigh');
            $product->categories()->sync([$category->id]);
        }

        $this->artisan('cache:run');
    }

    protected function tearDown(): void
    {
        File::delete(base_path('nina.json'));

        parent::tearDown();
    }

    private function filters(array $with = []): string
    {
        return view('nina::common.embed.filters', $with + ['type' => 'product'])->render();
    }

    public function test_a_listing_can_be_narrowed_by_one_field(): void
    {
        $this->get('/product?filter[style][]=road')->assertSee('Swift')->assertSee('Commuter')->assertDontSee('Climber');
    }

    public function test_several_values_of_a_field_widen_it(): void
    {
        $this->get('/product?filter[style][]=road&filter[style][]=mountain')->assertSee('Swift')->assertSee('Climber')->assertSee('Commuter');
    }

    public function test_every_chosen_field_has_to_match(): void
    {
        $this->get('/product?filter[style][]=road&filter[gears][]=21')->assertSee('Swift')->assertDontSee('Commuter')->assertDontSee('Climber');
    }

    public function test_a_single_value_still_works(): void
    {
        $this->get('/product?filter[style]=mountain')->assertSee('Climber')->assertDontSee('Swift');
    }

    public function test_a_field_that_is_not_a_filter_is_ignored(): void
    {
        $this->get('/product?filter[colour][]=blue')->assertSee('Swift')->assertSee('Climber');
    }

    public function test_an_empty_choice_is_ignored(): void
    {
        $this->get('/product?filter[style][]=')->assertSee('Swift')->assertSee('Climber');
    }

    public function test_a_category_can_be_narrowed_too(): void
    {
        $this->get('/product/category/bikes?filter[style][]=mountain')->assertSee('Climber')->assertDontSee('Swift');
    }

    public function test_a_listing_remembers_its_filter_when_it_is_come_back_to(): void
    {
        $this->get('/product/category/bikes?filtered=1&filter[style][]=mountain');

        $this->get('/product/category/bikes')->assertSee('Climber')->assertDontSee('Swift');
    }

    public function test_filtering_with_nothing_chosen_forgets_the_filter(): void
    {
        $this->get('/product/category/bikes?filtered=1&filter[style][]=mountain');
        $this->get('/product/category/bikes?filtered=1');

        $this->get('/product/category/bikes')->assertSee('Swift')->assertSee('Climber');
    }

    public function test_each_listing_remembers_its_own_filter(): void
    {
        $this->get('/product/category/bikes?filtered=1&filter[style][]=mountain');

        $this->get('/product')->assertSee('Swift')->assertSee('Climber');
    }

    public function test_the_next_page_keeps_the_filter(): void
    {
        config(['nina.display.product.pagination' => ['per-page' => 1, 'order' => 'alphabetical']]);

        $this->get('/product?filter[style][]=road')->assertSee('filter%5Bstyle%5D%5B0%5D=road', false);
    }

    public function test_the_form_offers_the_values_products_have_in_the_order_they_are_defined(): void
    {
        $html = $this->filters();

        $this->assertMatchesRegularExpression('/name="filter\[style\]\[\]" value="road".*Road<.*name="filter\[style\]\[\]" value="mountain".*Mountain</s', $html);
        $this->assertStringNotContainsString('Hybrid', $html);
    }

    public function test_numbers_are_offered_in_order(): void
    {
        $this->assertMatchesRegularExpression('/value="7".*value="21"/s', $this->filters());
    }

    public function test_a_field_every_product_shares_is_not_offered(): void
    {
        $this->assertStringNotContainsString('filter[maker]', $this->filters());
    }

    public function test_the_form_is_only_applied_by_its_button(): void
    {
        $html = $this->filters();

        $this->assertStringContainsString('type="checkbox"', $html);
        $this->assertStringContainsString('<input type="hidden" name="filtered" value="1">', $html);
        $this->assertStringContainsString('record-filters-submit', $html);
    }

    public function test_the_form_keeps_what_was_chosen_says_so_and_offers_to_clear_it(): void
    {
        request()->merge(['filter' => ['style' => ['road', 'mountain']]]);

        $html = $this->filters();

        $this->assertSame(2, substr_count($html, 'checked'));
        $this->assertStringContainsString('Road, Mountain', $html);
        $this->assertStringContainsString('record-filters-clear', $html);
    }

    public function test_the_form_only_offers_what_is_in_the_category(): void
    {
        Product::create(['name' => 'Elsewhere', 'reference' => 'elsewhere', 'cost' => 5, 'active' => true])->setParameter('style', 'hybrid');

        $this->assertStringNotContainsString('Hybrid', $this->filters(['category' => Category::where('reference', 'bikes')->first()]));
    }

    public function test_there_is_no_form_without_filters(): void
    {
        File::put(base_path('nina.json'), '{}');
        clearstatcache();

        $this->assertSame('', trim($this->filters()));
    }

    public function test_a_product_page_says_which_filter_it_was_found_with(): void
    {
        $this->get('/product/category/bikes?filtered=1&filter[style][]=road&filter[gears][]=21');

        $this->get('/product/swift')
            ->assertSee('record-filters-note', false)
            ->assertSee('Type: Road')
            ->assertSee('Gears: 21')
            ->assertSee(route('product.category.index', 'bikes'), false);
    }

    public function test_a_product_page_says_when_it_is_not_in_the_filtered_list(): void
    {
        $this->get('/product/category/bikes?filtered=1&filter[style][]=mountain');

        $this->get('/product/swift')->assertSee('Not in the filtered list');
        $this->get('/product/climber')->assertDontSee('Not in the filtered list');
    }

    public function test_a_product_page_says_nothing_without_a_filter(): void
    {
        $this->get('/product/swift')->assertDontSee('record-filters-note', false);
    }
}
