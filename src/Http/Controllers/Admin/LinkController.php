<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Link;

class LinkController extends Controller
{
    /**
     * Sort
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function doSort(Request $request) {
        if($request->link_id && is_array($request->link_id)) {
            foreach($request->link_id as $index => $link_id) {
                Link::where('id', $link_id)->update(['sequence' => $index + 1]);
            }

            return $this->sendSuccess();
        }

        abort(403);
    }
}
