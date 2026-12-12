<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Order;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Models\Order;

class PaymentController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    use \MrJohnMain\Nina\Traits\Controller\ChangesOrders;

    /**
     * An order's payments are on its own page
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function index($order_id)
    {
        return redirect()->route('admin.order.show', Order::findOrFail($order_id)->id);
    }

    /**
     * The same for one of them
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function show($order_id, $payment_id)
    {
        return redirect()->route('admin.order.show', Order::findOrFail($order_id)->payments()->findOrFail($payment_id)->order_id);
    }

    /**
     * Refund some or all of one of the order's payments
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refund(Request $request, Checkout $checkout, $order_id, $payment_id)
    {
        $payment = Order::findOrFail($order_id)->payments()->findOrFail($payment_id);
        $request->validate(['amount' => 'nullable|numeric|gt:0']);

        return $this->attemptChange(fn() => $checkout->refund($payment, $request->input('amount')), 'The payment has been refunded');
    }
}
