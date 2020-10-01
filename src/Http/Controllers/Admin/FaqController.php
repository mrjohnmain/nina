<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Faq;

class FaqController extends Controller
{
    /**
     * Sort
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function doSort(Request $request) {
        if($request->faq_id && is_array($request->faq_id)) {
            foreach($request->faq_id as $index => $faq_id) {
                Faq::where('id', $faq_id)->update(['sequence' => $index + 1]);
            }

            return $this->sendSuccess();
        }

        abort(403);
    }
}
