<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Faq;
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
        $view = view()->exists('faq.index') ? view('faq.index') : view('nina::faq.index');

        return $view->with('title', config('nina.sections.faq', 'Frequently Asked Questions'))
                    ->with('faqs', Faq::active()->sequenced()->get());
    }
}
