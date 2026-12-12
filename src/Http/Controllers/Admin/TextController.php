<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class TextController extends ResourceController
{
    protected const SEARCHED = ['name', 'reference', 'content'];

    protected $title = 'Site Text';

    protected $singular = 'Text';

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'reference', 'label' => 'Reference'],
            ['key' => 'updated_at', 'label' => 'Edited', 'type' => 'date'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function sections($text) {
        return [
            ['title' => 'Text', 'fields' => [
                ...$this->nameFields($text, 'Name', 'How the site finds it, so changing this can make it disappear.'),
                $this->field('content', 'Content', 'richtext', $text->content),
            ]],
            $this->activeSection($text),
        ];
    }
}
