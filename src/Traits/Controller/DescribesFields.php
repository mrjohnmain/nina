<?php

namespace MrJohnMain\Nina\Traits\Controller;

/**
 * Describes the parts of the admin area's Vue pages.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait DescribesFields {

    /**
     * Describe a field
     * @param string|array $path Its name, or the names leading to it, such as ['parameters', 'size']
     * @param string $label Label
     * @param string $type One of those in resources/assets/js/panel/fields/Field.vue
     * @param mixed $value Value
     * @param array [$more=[]] Anything else the field needs, such as options or help
     * @return array
     */
    protected function field($path, $label, $type, $value, array $more = []) {
        return ['path' => array_map('strval', (array) $path), 'label' => $label, 'type' => $type, 'value' => $value] + $more;
    }

    /** A list for a field to offer, kept in order, which the keys of a JSON object would not be */
    protected function options($options) {
        return collect($options)->map(fn($label, $value) => ['value' => $value, 'label' => $label])->values()->all();
    }

    /**
     * A button that does something
     * @param string $name What it says
     * @param string $icon Font Awesome icon
     * @param string $url Where it is sent
     * @param array [$more=[]] A method other than post, something to confirm, or a style of primary or danger
     * @return array
     */
    protected function action($name, $icon, $url, array $more = []) {
        return $more + ['name' => $name, 'icon' => $icon, 'url' => $url, 'method' => 'post', 'confirm' => null, 'style' => null];
    }

    protected function tab($name, $url, $active = false) {
        return ['name' => $name, 'url' => $url, 'active' => $active];
    }

    /** The fields the site's nina.json adds to a record */
    protected function parameterFields($record) {
        return $record->allParameters()->map(fn($parameter, $key) => $this->field(
            ['parameters', $key],
            $parameter->name,
            in_array($parameter->type, ['boolean', 'checkbox']) ? 'switch' : $parameter->type,
            in_array($parameter->type, ['boolean', 'checkbox']) ? (bool) $parameter->value : $parameter->value,
            ['required' => $parameter->required, 'help' => $parameter->help ?? null, 'options' => $this->options($parameter->options)]
        ))->values()->all();
    }
}
