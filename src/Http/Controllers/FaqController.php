<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FaqController extends Controller
{
    /**
     * Show the FAQ page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('nina::faq.index')
                    ->with('title', 'Frequently Asked Questions')
                    ->with('faqs', \MrJohnMain\Nina\Models\Faq::active()->sequenced()->get());
    }
}
