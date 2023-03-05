<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Get datatables
     * @return \Collection
     */
    public function data(Request $request) {
        return $this->datatables()
                        ->addColumn('thumbnail', function($gallery) {
                            return route('gallery.thumbnail', $gallery->id);
                        })
                        ->toJson();
    }
}