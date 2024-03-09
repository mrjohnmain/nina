<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ResponseController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the form response dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        return view('nina::admin.response.index')
                    ->with('title', 'Form Responses')
                    ->with('forms', Form::active()->ordered()->get())
                    ->with('blacklist', $request->blacklist);
    }
}
