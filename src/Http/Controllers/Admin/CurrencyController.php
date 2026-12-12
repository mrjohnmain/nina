<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class CurrencyController extends ResourceController
{
    protected const SEARCHED = ['name', 'code'];

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'symbol', 'label' => 'Symbol'],
            ['key' => 'code', 'label' => 'Code', 'value' => fn($currency) => $currency->code ?: 'None, so not sold in'],
            ['key' => 'exchange_rate', 'label' => 'Exchange rate', 'value' => fn($currency) => $currency->is_main ? 'The main currency' : $currency->rate],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function sections($currency) {
        return [
            ['title' => 'Currency', 'fields' => [
                $this->field('name', 'Name', 'text', $currency->name, ['required' => true]),
                $this->field('symbol', 'Symbol', 'text', $currency->symbol, ['required' => true, 'half' => true]),
                $this->field('code', 'Code', 'text', $currency->code, ['half' => true, 'help' => 'Three capitals, such as EUR. Customers cannot pay in it without one.']),
                $this->field('exchange_rate', 'Exchange rate', 'number', $currency->exists ? (float) $currency->exchange_rate : null, ['required' => true, 'help' => 'How many of these one ' . \MrJohnMain\Nina\Localisation\Currency::code() . ' buys.']),
            ]],
            $this->activeSection($currency),
        ];
    }
}
