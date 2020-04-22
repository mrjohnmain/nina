<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Models\Help;
use MrJohnMain\Nina\Http\Requests\Help as HelpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HelpController extends \MrJohnMain\Nina\Http\Controllers\HelpController
{
    protected $route_prefix = 'admin.';

    /**
     * Show the help dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::admin.help.index')
                    ->with('title', 'Help Tickets')
                    ->with('help_open', Help::open()->orderBy('id', 'desc')->get())
                    ->with('help_closed', Help::closed()->orderBy('id', 'desc')->get());
    }
}
