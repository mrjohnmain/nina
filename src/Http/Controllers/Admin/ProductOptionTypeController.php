<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

/**
 * The same as an attribute type, with the values that customers choose from.
 */
class ProductOptionTypeController extends ProductAttributeTypeController
{
    protected $title = 'Option Type';

    protected function moreSections($type) {
        return [['title' => 'Values', 'fields' => [$this->field('values', 'Values', 'repeater', [], [
            'name' => 'product_option_type_value',
            'noun' => 'value',
            'titled' => 'product_option_type_value_name',
            'fields' => [
                $this->field('product_option_type_value_name', 'Name', 'text', '', ['required' => true, 'half' => true]),
                $this->field('product_option_type_value_reference', 'Reference', 'text', '', ['required' => true, 'half' => true, 'slugOf' => 'product_option_type_value_name']),
                $this->field('product_option_type_value_content', 'Description', 'textarea', ''),
                $this->field('product_option_type_value_active', 'Active', 'switch', true),
            ],
            'items' => $type->exists ? $type->values->map(fn($value) => ['id' => $value->id, 'values' => [
                'product_option_type_value_name' => $value->name,
                'product_option_type_value_reference' => $value->reference,
                'product_option_type_value_content' => $value->content,
                'product_option_type_value_active' => (bool) $value->active,
            ]]) : [],
        ])]]];
    }
}
