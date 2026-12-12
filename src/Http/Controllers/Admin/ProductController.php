<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Library\Component;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Models\ProductAttributeType;
use MrJohnMain\Nina\Models\Shop;
use MrJohnMain\Nina\Models\VatRate;

class ProductController extends CollateralController
{
    protected function columns() {
        // When it was published matters less than it does for a post
        $columns = array_values(array_filter(parent::columns(), fn($column) => $column['key'] !== 'published_at'));

        array_splice($columns, 1, 0, [
            ['key' => 'thumbnail', 'label' => 'Image', 'type' => 'image', 'sortable' => false, 'value' => fn($product) => $this->thumbnail($product)],
            ['key' => 'category', 'label' => 'Categories', 'sortable' => false, 'value' => fn($product) => $product->categories->pluck('hierarchical_name')->implode(', ')],
        ]);

        return [...$columns, ['key' => 'featured', 'label' => 'Featured', 'type' => 'boolean']];
    }

    protected function query() {
        return parent::query()->with('categories', 'images');
    }

    protected function sections($product) {
        $publishing = $this->publishing($product);
        $publishing['fields'][] = $this->field('featured', 'Featured', 'switch', (bool) $product->featured);

        return [
            ['title' => 'Product', 'fields' => [
                ...$this->nameFields($product, 'Name', 'The last part of its address.'),
                $this->field('abstract', 'Abstract', 'textarea', $product->abstract, ['help' => 'A short introduction, for lists of products.']),
                $this->richText($product, 'content', 'Content'),
            ]],
            Component::enabled('commerce') ? $this->selling($product) : null,
            ['title' => 'Options', 'fields' => [$this->optionsField($product)]],
            Component::enabled('commerce') ? $this->combinations($product) : null,
            ['title' => 'Attributes', 'fields' => [$this->attributesField($product)]],
            $this->images($product),
            $this->files($product),
            Component::enabled('purchase') ? ['title' => 'Where else to buy it', 'fields' => [$this->purchaseField($product)]] : null,
            $this->siteFields($product),
            $publishing,
            $this->grouping($product),
            ['title' => 'Related products', 'aside' => true, 'fields' => [
                $this->field('related_product_id', 'Related products', 'choices', $product->exists ? $product->related()->pluck('products.id') : [], ['options' => $this->options(Product::when($product->exists, fn($query) => $query->whereKeyNot($product->id))->orderBy('name')->pluck('name', 'id'))]),
            ]],
        ];
    }

    protected function viewUrl($product) {
        return route('product.category.index', [$product->path, 'preview' => true]);
    }

    /** What quantities were when the form was opened, as some could be sold before it is saved */
    protected function hidden($product) {
        if(!$product->exists || !Component::enabled('commerce')) {
            return [];
        }

        return ['quantity_was' => $product->quantity, 'product_combination_quantity_was' => collect($product->combinationList())->pluck('quantity', 'key')];
    }

    protected function selling($product) {
        $shops = Shop::orderBy('name')->pluck('name', 'id');

        return ['title' => 'Selling', 'fields' => [
            $this->field('cost', 'Cost', 'number', $product->exists ? (float) $product->cost : 0, ['required' => true, 'half' => true, 'min' => 0, 'help' => 'It cannot be bought at 0.']),
            $this->field('quantity', 'Quantity', 'number', $product->quantity ?? 0, ['required' => true, 'half' => true, 'min' => 0, 'step' => 1]),
            $this->field('vat_rate_id', 'VAT rate', 'select', $product->vat_rate_id, ['half' => true, 'options' => $this->options(VatRate::orderBy('name')->pluck('name', 'id'))]),
            ...($shops->isNotEmpty() ? [$this->field('shop_id', 'Shop', 'select', $product->shop_id, ['half' => true, 'options' => $this->options($shops)])] : []),
        ]];
    }

    protected function optionsField($product) {
        $sold = Component::enabled('commerce');

        return $this->field('options', 'Options', 'repeater', [], [
            'name' => 'product_option',
            'noun' => 'option',
            'titled' => 'product_option_type_value_id',
            'was' => $sold ? ['product_option_quantity'] : [],
            'fields' => [
                $this->field('product_option_type_value_id', 'Option', 'select', '', ['required' => true, 'options' => $this->options(\MrJohnMain\Nina\Helpers\Product::optionTypeValues())]),
                ...($sold ? [
                    $this->field('product_option_quantity', 'Quantity', 'number', 0, ['half' => true, 'min' => 0, 'step' => 1]),
                    $this->field('product_option_cost', 'Cost', 'number', 0, ['half' => true, 'min' => 0, 'help' => 'In place of the product\'s, or 0 for the same.']),
                ] : []),
                $this->field('product_option_content', 'Description', 'textarea', ''),
                $this->field('image-product-option', 'Images', 'images', null, ['upload' => route('admin.product.option.image.store', [$product->identifier, 'option']), 'existing' => []]),
                $this->field('product_option_active', 'Active', 'switch', true),
            ],
            'items' => $product->exists ? $product->options()->with('images')->get()->map(fn($option) => [
                'id' => $option->id,
                'existing' => ['image-product-option' => $option->images->map(fn($image) => ['id' => $image->id, 'name' => $image->name, 'url' => route('product.option.image.thumbnail', [$product->id, $option->id, $image->id])])],
                'values' => [
                    'product_option_type_value_id' => $option->product_option_type_value_id,
                    'product_option_quantity' => $option->quantity,
                    'product_option_cost' => (float) $option->cost,
                    'product_option_content' => $option->content,
                    'product_option_active' => (bool) $option->active,
                ],
            ]) : [],
        ]);
    }

    protected function attributesField($product) {
        return $this->field('attributes', 'Attributes', 'repeater', [], [
            'name' => 'product_attribute',
            'noun' => 'attribute',
            'titled' => 'product_attribute_type_id',
            'fields' => [
                $this->field('product_attribute_type_id', 'Attribute', 'select', '', ['required' => true, 'options' => $this->options(ProductAttributeType::active()->ordered()->pluck('name', 'id'))]),
                $this->field('product_attribute_content', 'Description', 'textarea', ''),
                $this->field('product_attribute_active', 'Active', 'switch', true),
            ],
            'items' => $product->exists ? $product->attributes()->get()->map(fn($attribute) => ['id' => $attribute->id, 'values' => [
                'product_attribute_type_id' => $attribute->product_attribute_type_id,
                'product_attribute_content' => $attribute->content,
                'product_attribute_active' => (bool) $attribute->active,
            ]]) : [],
        ]);
    }

    protected function purchaseField($product) {
        return $this->field('purchase_urls', 'Where else to buy it', 'repeater', [], [
            'name' => 'purchase_url',
            'noun' => 'link',
            'titled' => 'purchase_url_label',
            'fields' => [
                $this->field('purchase_url_url', 'Address', 'url', '', ['required' => true]),
                $this->field('purchase_url_label', 'Label', 'text', '', ['help' => 'Buy Now if this is empty.']),
                $this->field('purchase_url_active', 'Active', 'switch', true),
            ],
            'items' => $product->exists ? $product->purchaseUrls->map(fn($url) => ['id' => $url->id, 'values' => [
                'purchase_url_url' => $url->url,
                'purchase_url_label' => $url->getRawOriginal('label'),
                'purchase_url_active' => (bool) $url->active,
            ]]) : [],
        ]);
    }

    protected function combinations($product) {
        $combinations = $product->exists ? $product->combinationList() : null;

        if(!$combinations) {
            return ['title' => 'Stock of combinations', 'note' => 'With options of two or more types, such as a size and a colour, stock can be counted for each combination. Save its options first.', 'fields' => []];
        }

        return ['title' => 'Stock of combinations', 'fields' => [
            $this->field('combination_stock', 'Count stock for each combination', 'switch', (bool) $product->combination_stock, ['help' => 'In place of the quantities of the product and its options.']),
            ...collect($combinations)->map(fn($combination) => $this->field(['product_combination_quantity', $combination['key']], $combination['name'], 'number', $combination['quantity'], ['half' => true, 'min' => 0, 'step' => 1, 'required' => true, 'when' => ['field' => 'combination_stock', 'in' => [true]]])),
        ]];
    }
}
