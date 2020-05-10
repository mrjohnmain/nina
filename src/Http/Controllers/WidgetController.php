<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Form;
use MrJohnMain\Nina\Library\Widget;
use MrJohnMain\Nina\Models\Response;
use Illuminate\Support\Facades\Validator;

class WidgetController extends Controller
{
    /**
     * Store a response
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(Request $request, $reference, $id)
    {
        if($message = Widget::process($reference, $id)) {
            return $this->sendSuccess($message);
        }

        abort(404);
    }
}
