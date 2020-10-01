<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Order;

class OrderController extends Controller
{
    protected $default_sort_column = 'ordered_at';
    protected $default_sort_direction = 'desc';

    /**
     * Ship the order
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function ship(Request $request, $order_id)
    {
        if($order = Order::find($order_id)) {
            if($order->ship())
                return $this->sendSuccess('The Order has been shipped');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Charge the order
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function charge(Request $request, $order_id)
    {
        if($order = Order::find($order_id)) {
            if($order->charge())
                return $this->sendSuccess('Payment has been taken');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Cancel the order
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function cancel(Request $request, $order_id)
    {
        if($order = Order::find($order_id)) {
            if($order->cancel())
                return $this->sendSuccess('Payment has been cancelled');

            return $this->sendFailure();
        }

        abort(404);
    }
}
