<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Models\Order;

class OrderController extends Controller
{
    use \MrJohnMain\Nina\Traits\Controller\ChangesOrders;

    protected $default_sort_column = 'ordered_at';
    protected $default_sort_direction = 'desc';

    /**
     * Ship the order
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function ship(Checkout $checkout, $order_id)
    {
        $order = Order::findOrFail($order_id);

        return $this->attemptChange(fn() => $checkout->ship($order), 'The order has been marked as shipped');
    }

    /**
     * Record that the order was paid for outside the site
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function charge(Checkout $checkout, $order_id)
    {
        $order = Order::findOrFail($order_id);

        return $this->attemptChange(fn() => $checkout->charge($order), 'The order has been marked as paid');
    }

    /**
     * Cancel the order, refunding anything paid
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function cancel(Checkout $checkout, $order_id)
    {
        $order = Order::findOrFail($order_id);

        return $this->attemptChange(fn() => $checkout->cancel($order), 'The order has been cancelled');
    }

    /**
     * Save the fields that the site's nina.json adds to orders
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function parameters(Request $request, $order_id)
    {
        $order = Order::findOrFail($order_id);
        $this->validateParameters($request, $order);
        $order->saveParameters($request);

        return $this->sendSuccess('The details have been saved');
    }
}
