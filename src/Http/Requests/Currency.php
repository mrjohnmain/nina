<?php

namespace MrJohnMain\Nina\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Currency extends FormRequest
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
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'code.not_in' => 'Payments cannot be taken in that currency.',
            'code.in' => 'The code cannot be changed once the currency has been used.',
        ];
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $currency = \MrJohnMain\Nina\Models\Currency::find($this->route()->parameter('currency'));
        $used = $currency?->code && ($currency->is_main || $currency->orders()->exists());

        return [
            'name' => 'required',
            'symbol' => 'required',
            'code' => [
                $used ? 'required' : 'nullable',
                'alpha:ascii',
                'size:3',
                'uppercase',
                Rule::notIn(\MrJohnMain\Nina\Localisation\Currency::UNSUPPORTED),
                Rule::unique('currencies')->ignore($currency)->whereNull('deleted_at'),
                // Refunds are counted in it, so an order's currency cannot become another
                ...($used ? [Rule::in([$currency->code])] : []),
            ],
            'exchange_rate' => 'required|numeric|gt:0|max:999999999',
        ];
    }
}
