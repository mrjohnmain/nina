<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TagController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Display editor
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request)
    {
        return view('nina::admin.tag.edit')
                    ->with('tag', null);
    }
}
