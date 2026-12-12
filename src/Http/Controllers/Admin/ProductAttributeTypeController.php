<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class ProductAttributeTypeController extends ResourceController
{
    protected $title = 'Attribute Type';

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'reference', 'label' => 'Reference'],
            ['key' => 'highlight', 'label' => 'Highlighted', 'type' => 'boolean'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function sections($type) {
        return [
            ['title' => $this->singular(), 'fields' => [...$this->nameFields($type), $this->field('content', 'Description', 'richtext', $type->content)]],
            ...$this->moreSections($type),
            ['title' => 'Publishing', 'aside' => true, 'fields' => [
                $this->field('active', 'Active', 'switch', (bool) $type->active),
                $this->field('highlight', 'Highlighted', 'switch', (bool) $type->highlight),
            ]],
        ];
    }

    protected function moreSections($type) {
        return [];
    }
}
