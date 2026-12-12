<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use MrJohnMain\Nina\Localisation\Currency as Money;
use MrJohnMain\Nina\Models\Address;
use MrJohnMain\Nina\Models\BasketItem;
use MrJohnMain\Nina\Models\Currency;
use MrJohnMain\Nina\Models\Payment;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Models\ProductAttributeType;
use MrJohnMain\Nina\Models\ProductOptionType;
use MrJohnMain\Nina\Models\Shop;
use MrJohnMain\Nina\Tests\CommerceTestCase;

/**
 * The parts of the catalogue that selling depends on.
 */
class CatalogueTest extends CommerceTestCase
{
    private const AJAX = ['HTTP_X-Requested-With' => 'XMLHttpRequest'];

    private function values(array $values): array
    {
        $fields = ['name' => 'Size', 'reference' => 'size', 'active' => 1, 'product_option_type_value_id' => array_keys($values)];

        foreach ($values as $id => $name) {
            $fields['product_option_type_value_name'][$id] = $name;
            $fields['product_option_type_value_reference'][$id] = strtolower($name);
            $fields['product_option_type_value_active'][$id] = 1;
        }

        return $fields;
    }

    public function test_the_values_of_an_option_type_are_saved_with_it(): void
    {
        $this->admin()->post(route('admin.product-option-type.store'), $this->values(['new-1' => 'Small', 'new-2' => 'Large']), self::AJAX)->assertOk();

        $this->assertSame(['Small', 'Large'], ProductOptionType::first()->activeValues()->orderBy('id')->pluck('name')->all());
    }

    public function test_the_values_of_an_option_type_can_be_changed_and_removed(): void
    {
        $type = ProductOptionType::create(['name' => 'Size', 'reference' => 'size', 'active' => true]);
        $kept = $type->values()->create(['name' => 'Smal', 'reference' => 'small']);
        $removed = $type->values()->create(['name' => 'Huge', 'reference' => 'huge']);

        $this->admin()->put(route('admin.product-option-type.update', $type->id), $this->values([$kept->id => 'Small']) + ['product_option_type_value_delete' => [$removed->id, 'new-1']], self::AJAX)->assertOk();

        $this->assertSame([$kept->id => 'Small'], $type->values()->pluck('name', 'id')->all());
    }

    public function test_attributes_are_saved_changed_and_removed(): void
    {
        $product = $this->product();
        $type = ProductAttributeType::create(['name' => 'Cloth', 'reference' => 'cloth', 'active' => true, 'highlight' => true]);
        $kept = $product->attributes()->create(['product_attribute_type_id' => $type->id, 'content' => 'Wol']);
        $removed = $product->attributes()->create(['product_attribute_type_id' => $type->id, 'content' => 'Silk']);

        $this->admin()->put(route('admin.product.update', $product->id), [
            'name' => 'Scarf', 'reference' => $product->reference,
            'product_attribute_id' => [$kept->id, 'new'],
            'product_attribute_type_id' => [$kept->id => $type->id, 'new' => $type->id],
            'product_attribute_content' => [$kept->id => 'Wool', 'new' => 'Cotton'],
            'product_attribute_active' => [$kept->id => 1, 'new' => 1],
            'product_attribute_delete' => [$removed->id, 'new'],
        ], self::AJAX)->assertOk();

        $this->assertSame(['Wool', 'Cotton'], $product->highlightedAttributes()->orderBy('product_attributes.id')->pluck('content')->all());
        $this->assertSame(2, $type->attributes()->count());
    }

    public function test_options_can_be_removed(): void
    {
        $product = $this->product();
        $option = $this->option($product);

        $this->admin()->put(route('admin.product.update', $product->id), ['name' => 'Scarf', 'reference' => $product->reference, 'product_option_delete' => [$option->id, 'new']], self::AJAX)->assertOk();

        $this->assertSame(0, $product->options()->count());
    }

    public function test_related_products_are_related_both_ways(): void
    {
        [$scarf, $hat, $gloves] = [$this->product(), $this->product(), $this->product()];
        $scarf->relate($hat);
        $this->assertSame([true, true], [$scarf->isRelated($hat), $hat->isRelated($scarf)]);

        $scarf->unrelate($hat);
        $this->assertSame([false, false], [$scarf->isRelated($hat), $hat->isRelated($scarf)]);

        $this->admin()->put(route('admin.product.update', $scarf->id), ['name' => 'Scarf', 'reference' => $scarf->reference, 'related_product_id' => [$gloves->id, '']], self::AJAX)->assertOk();
        $this->assertTrue($gloves->isRelated($scarf));
    }

    public function test_a_site_that_is_not_selling_only_lists_the_options(): void
    {
        config(['nina.components.commerce' => false]);
        $product = $this->product();
        $this->option($product);

        $this->get('/product/'.$product->reference)->assertOk()->assertSee('Size</label> Large', false);
    }

    public function test_highlighted_options_and_their_types_are_found(): void
    {
        $product = $this->product();
        $option = $this->option($product);
        $option->optionType->update(['highlight' => true]);

        $this->assertSame([$option->id], $product->highlightedOptions()->pluck('product_options.id')->all());
        $this->assertSame(1, $product->activeOptionTypes()->get()->count());
    }

    public function test_the_most_viewed_products_come_first(): void
    {
        $this->product(['views' => 1]);
        $popular = $this->product(['views' => 9]);

        $this->assertSame($popular->id, Product::popularity()->first()->id);
    }

    public function test_only_products_a_visitor_can_open_are_featured_or_popular(): void
    {
        $open = $this->product(['featured' => true]);
        $this->product(['featured' => true, 'registered' => true]);
        $this->product(['featured' => true, 'published_at' => now()->addDay()]);

        $this->assertSame([$open->id], \MrJohnMain\Nina\Library\Product::featured()->pluck('id')->all());
        $this->assertSame([$open->id], \MrJohnMain\Nina\Library\Product::popular()->pluck('id')->all());
    }

    public function test_a_product_with_no_reference_is_given_one(): void
    {
        $this->assertSame(8, strlen($this->product(['reference' => null])->reference));
    }

    public function test_a_shop_finds_everything_in_it(): void
    {
        $shop = Shop::create(['name' => 'Market', 'reference' => 'market', 'active' => true]);
        $product = $this->product(['shop_id' => $shop->id]);
        $option = ProductOptionType::create(['shop_id' => $shop->id, 'name' => 'Size', 'reference' => 'size']);
        $attribute = ProductAttributeType::create(['shop_id' => $shop->id, 'name' => 'Cloth', 'reference' => 'cloth']);

        $this->assertSame([$product->id, $option->id, $attribute->id], [$shop->products->first()->id, $shop->productOptionTypes->first()->id, $shop->productAttributeTypes->first()->id]);
        $this->assertSame([$shop->id, $shop->id, $shop->id], [$product->shop->id, $option->shop->id, $attribute->shop->id]);
    }

    public function test_a_product_can_be_put_in_a_shop(): void
    {
        $shop = Shop::create(['name' => 'Market', 'reference' => 'market', 'active' => true]);
        $product = $this->product();

        $this->admin()->get(route('admin.product.edit', $product->id), self::AJAX)->assertSee('Market');
        $this->put(route('admin.product.update', $product->id), ['name' => 'Scarf', 'reference' => $product->reference, 'shop_id' => $shop->id], self::AJAX)->assertOk();

        $this->assertSame($shop->id, $product->fresh()->shop_id);
    }

    public function test_every_record_of_a_sale_leads_to_the_others(): void
    {
        $this->actingAs($user = $this->user());
        $rate = $this->vatRate(20);
        $product = $this->product(['vat_rate_id' => $rate->id]);
        $option = $this->option($product);
        $this->addToBasket($product, 1, $option);
        $this->checkout();
        $item = \MrJohnMain\Nina\Models\OrderItem::first();
        $currency = Currency::main();

        $this->assertSame([$product->id, $currency->id], [$item->product->id, $item->currency->id]);
        $this->assertSame([$item->order_id, $item->id, Payment::first()->id], [$currency->orders->first()->id, $currency->orderItems->first()->id, $currency->payments->first()->id]);
        $this->assertSame([$item->order->id, $item->id, BasketItem::first()->id], [$item->order_id, $rate->orderItems->first()->id, $rate->basketItems->first()->id]);
        $this->assertSame([$product->id, $option->id, $option->id, $option->id], [$option->product->id, $option->value->options->first()->id, $option->optionType->options->first()->id, $option->optionType->activeOptions->first()->id]);
        $this->assertSame([$user->id, $item->order_id], [Address::first()->user->id, Address::first()->orders->first()->id]);
    }

    public function test_the_profile_shows_whether_delivery_is_separate(): void
    {
        $this->assertSame([true, false], [(new Address())->use_billing, Address::create(['user_id' => $this->user()->id])->use_billing]);
    }

    public function test_a_cost_is_still_formatted_on_its_own(): void
    {
        $this->assertSame('1,234.50', Money::format(1234.5));
    }
}
