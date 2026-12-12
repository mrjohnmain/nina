<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class VoucherController extends ResourceController
{
    protected const DATE_FORMAT = 'Y-m-d\TH:i';

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'reference', 'label' => 'Code'],
            ['key' => 'value', 'label' => 'Discount', 'sortable' => false, 'value' => fn($voucher) => $voucher->summary()],
            ['key' => 'start_at', 'label' => 'From', 'type' => 'datetime', 'empty' => 'Any time'],
            ['key' => 'end_at', 'label' => 'Until', 'type' => 'datetime', 'empty' => 'Any time'],
            ['key' => 'uses', 'label' => 'Used', 'value' => fn($voucher) => $voucher->uses . ($voucher->max_uses ? ' of ' . $voucher->max_uses : '')],
            ['key' => 'usable', 'label' => 'Usable', 'type' => 'boolean', 'sortable' => false],
        ];
    }

    protected function sections($voucher) {
        return [
            ['title' => 'Voucher', 'fields' => [
                $this->field('name', 'Name', 'text', $voucher->name, ['required' => true]),
                $this->field('reference', 'Code', 'text', $voucher->reference, ['required' => true, 'help' => 'What customers type.']),
                $this->field('value', 'Discount', 'number', $voucher->exists ? (float) $voucher->value : null, ['required' => true, 'half' => true, 'min' => 0.01]),
                $this->field('percentage', 'Taken as', 'select', (int) $voucher->percentage, ['required' => true, 'half' => true, 'options' => $this->options([\MrJohnMain\Nina\Localisation\Currency::symbol(), '%'])]),
            ]],
            ['title' => 'When it can be used', 'fields' => [
                $this->field('start_at', 'From', 'datetime-local', $voucher->start_at?->format(self::DATE_FORMAT), ['half' => true, 'help' => 'Any time if this is empty.']),
                $this->field('end_at', 'Until', 'datetime-local', $voucher->end_at?->format(self::DATE_FORMAT), ['half' => true]),
                $this->field('max_uses', 'Most orders that can use it', 'number', $voucher->max_uses ?? 0, ['required' => true, 'min' => 0, 'help' => '0 for no limit.']),
            ]],
            $this->siteFields($voucher),
            $this->activeSection($voucher, null, true),
        ];
    }
}
