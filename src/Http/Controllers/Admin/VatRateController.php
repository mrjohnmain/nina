<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class VatRateController extends ResourceController
{
    protected const SEARCHED = ['name'];

    protected $title = 'VAT Rate';

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'value', 'label' => 'Rate', 'value' => fn($rate) => (float) $rate->value . '%'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function sections($rate) {
        return [
            ['title' => 'VAT rate', 'fields' => [
                $this->field('name', 'Name', 'text', $rate->name, ['required' => true]),
                $this->field('value', 'Rate', 'number', $rate->exists ? (float) $rate->value : null, ['required' => true, 'min' => 0, 'help' => 'A percentage.']),
            ]],
            $this->activeSection($rate),
        ];
    }
}
