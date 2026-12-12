<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class ShopController extends ResourceController
{
    protected function query() {
        return parent::query()->withCount('products');
    }

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'reference', 'label' => 'Reference'],
            ['key' => 'products_count', 'label' => 'Products', 'type' => 'number', 'order' => 'products_count'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function sections($shop) {
        return [
            ['title' => 'Shop', 'fields' => [...$this->nameFields($shop), $this->field('content', 'Description', 'richtext', $shop->content)]],
            $this->siteFields($shop),
            $this->activeSection($shop),
        ];
    }
}
