<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Page;

class PageController extends Controller
{
    /**
     * Section Count
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function sectionCount(Request $request, $reference) {
        return $this->sendResponse(Page::sectionCount($reference));
    }
}
