<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;

class ShopController extends Controller
{

    /**
     * Get datatables
     * @return \Collection
     */
    public function data(Request $request) {
        return $this->datatables()
                        ->addColumn('product_count', function($shop) {
                            return $shop->products()->count();
                        })
                        ->toJson();
    }
}
