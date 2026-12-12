<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class InformationController extends ResourceController
{
    protected const SEARCHED = ['name', 'reference', 'content'];

    protected $singular = 'Information';

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'reference', 'label' => 'Reference'],
            ['key' => 'content', 'label' => 'Content', 'sortable' => false, 'value' => fn($information) => \Str::limit($information->content, 80)],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function sections($information) {
        return [
            ['title' => 'Information', 'fields' => [
                ...$this->nameFields($information, 'Name', 'How the site finds it, so changing this can make it disappear.'),
                $this->field('content', 'Content', 'textarea', $information->content),
            ]],
            $this->activeSection($information),
        ];
    }
}
