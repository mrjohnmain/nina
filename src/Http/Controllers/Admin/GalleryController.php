<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Product;

class GalleryController extends Controller
{
    /**
     * Get datatables
     * @return \Collection
     */
    public function data(Request $request) {
        return $this->datatables()
                        ->addColumn('thumbnail', function($product) {
                            return route('gallery.thumbnail', $product->id);
                        })
                        ->toJson();
    }
}