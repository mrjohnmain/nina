<?php

namespace MrJohnMain\Nina\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Who is buying, and where it goes. The address fields are named as they are on the profile form.
 */
class Checkout extends FormRequest
{
    private const ADDRESS_FIELDS = ['line_1', 'line_2', 'town', 'county', 'postcode', 'country'];

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $countries = array_keys(\MrJohnMain\Nina\Library\Checkout::countries());
        $country = $this->input('country.' . $this->deliveryType());
        $methods = array_keys(\MrJohnMain\Nina\Library\Checkout::deliveryMethods(is_string($country) ? $country : null, \MrJohnMain\Nina\Library\Basket::current()));

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone_mobile.billing' => 'nullable|string|max:255',
            'use_address_billing' => 'boolean',
            'delivery_method' => config('nina.commerce.delivery') ? ['required', Rule::in($methods)] : 'prohibited',
        ];

        foreach($this->boolean('use_address_billing') ? ['billing'] : ['billing', 'delivery'] as $type) {
            $rules += [
                'line_1.' . $type => 'required|string|max:255',
                'line_2.' . $type => 'nullable|string|max:255',
                'town.' . $type => 'required|string|max:255',
                'county.' . $type => 'nullable|string|max:255',
                'postcode.' . $type => 'required|string|max:20',
                'country.' . $type => ['required', Rule::in($countries)],
            ];
        }

        return $rules + $this->parameters()[0];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        $attributes = [];

        foreach(['billing', 'delivery'] as $type) {
            foreach(self::ADDRESS_FIELDS as $field) {
                $attributes[$field . '.' . $type] = $type . ' ' . str_replace(['line_1', 'line_2'], ['address', 'address line 2'], $field);
            }
        }

        return $attributes + ['telephone_mobile.billing' => 'telephone'] + $this->parameters()[1];
    }

    /**
     * Columns for the order
     * @return array
     */
    public function details()
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'telephone' => $this->input('telephone_mobile.billing'),
            'billing_address' => $this->address('billing'),
            'delivery_address' => $this->address($this->deliveryType()),
            // Only what was asked for, as others are for the site to fill in
            'parameters' => collect($this->validated('parameters', []))->filter(fn($value) => filled($value))->all(),
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return ['delivery_method.in' => 'Please choose a way of delivering to that country.'];
    }

    private function parameters()
    {
        return \MrJohnMain\Nina\Library\Parameter::rules('order', null, fn($parameter) => !empty($parameter->checkout));
    }

    private function deliveryType()
    {
        return $this->boolean('use_address_billing') ? 'billing' : 'delivery';
    }

    private function address($type)
    {
        return collect(self::ADDRESS_FIELDS)->mapWithKeys(fn($field) => [$field => $this->input($field . '.' . $type)])->all();
    }
}
