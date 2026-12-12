<?php

namespace MrJohnMain\Nina\Http\Requests;

class Product extends Collateral
{
    private const LARGEST_COST = 99999999.99;

    /**
     * A quantity nobody changed is left as it is, as some could have been sold since the form was opened
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        if($this->has('quantity_was') && $this->quantity === $this->quantity_was) {
            $this->offsetUnset('quantity');
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return parent::rules() + [
            'cost' => 'sometimes|required|numeric|min:0|max:' . self::LARGEST_COST,
            'quantity' => 'sometimes|required|integer|min:0',
            'product_option_cost.*' => 'nullable|numeric|min:0|max:' . self::LARGEST_COST,
            'product_option_quantity.*' => 'nullable|integer|min:0',
            'combination_stock' => 'sometimes|boolean',
            'product_combination_quantity.*' => 'nullable|integer|min:0',
        ];
    }
}
