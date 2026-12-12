<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Order;

class OrderController extends Controller
{
    private const PER_PAGE = 20;

    /**
     * Show the orders someone has made
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $view = view()->exists('order.index') ? view('order.index') : view('nina::order.index');

        return $view->with('title', 'My Orders')
                    ->with('orders', $request->user()->orders()->complete()->with('currency', 'payments')->latest('id')->simplePaginate(self::PER_PAGE));
    }

    /**
     * Show an order to whoever made it, or whoever has the link from its email
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $reference)
    {
        $order = Order::where('reference', $reference)->first();

        // The same answer either way, so that nobody can find out which references are real
        if(!$order || (!$request->hasValidSignature() && !$order->isAuthorised())) {
            abort(404);
        }

        $view = view()->exists('order.show') ? view('order.show') : view('nina::order.show');

        return $view->with('title', 'Order ' . $order->reference)
                    ->with('order', $order);
    }
}
