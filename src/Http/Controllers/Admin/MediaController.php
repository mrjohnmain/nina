<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;

class MediaController extends Controller
{
    /**
     * Get datatables
     * @return \Collection
     */
    public function data(Request $request) {
        return $this->datatables()
                        ->addColumn('thumbnail', function($media) {
                            return route('media.thumbnail', $media->id);
                        })
                        ->toJson();
    }
}