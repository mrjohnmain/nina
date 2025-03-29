<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use MrJohnMain\Nina\Library\Widget;

class WidgetController extends Controller
{
    /**
     * Store a response
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(Request $request, $type, $reference = null)
    {
        if($response = Widget::process($request, $type, $reference)) {
            if($response instanceof Response) {
                return $response;
            }

            return $this->sendSuccess($response);
        }

        abort(404);
    }
}
