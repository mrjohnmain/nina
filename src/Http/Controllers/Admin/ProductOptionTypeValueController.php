<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\ProductOptionType;
use MrJohnMain\Nina\Http\Requests\ProductOptionType as ProductOptionTypeRequest;

class ProductOptionTypeValueController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Create a record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function create(Request $request)
    {
        return view('nina::admin.product-option-type.value.create')
                    ->with('product_option_type_value', new \MrJohnMain\Nina\Models\ProductOptionTypeValue);
    }
}
