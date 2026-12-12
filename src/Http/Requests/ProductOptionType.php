<?php

namespace MrJohnMain\Nina\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductOptionType extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required',
            'product_option_type_value_name.*' => 'required',
            'product_option_type_value_reference.*' => 'required',
        ];
    }

    /**
     * What to call those that are in rows
     *
     * @return array
     */
    public function attributes()
    {
        return ['product_option_type_value_name.*' => 'name', 'product_option_type_value_reference.*' => 'reference'];
    }
}
