<?php

namespace App\Http\Controllers\Admin;

use App\Help;
use App\Http\Requests\Help as HelpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HelpController extends \App\Http\Controllers\HelpController
{
    protected $route_prefix = 'admin.';

    /**
     * Show the help dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('admin.help.index')
                    ->with('title', 'Help Tickets')
                    ->with('help_open', Help::open()->orderBy('id', 'desc')->get())
                    ->with('help_closed', Help::closed()->orderBy('id', 'desc')->get());
    }
}
