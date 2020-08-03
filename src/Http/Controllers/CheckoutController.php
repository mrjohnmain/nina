<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    /**
     * Show the FAW page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $view = view()->exists('checkout.index') ? view('checkout.index') : view('nina::checkout.index');

        return $view->with('title', 'Checkout')
                    ->with('basket', $this->active_user->basket);
    }
}
