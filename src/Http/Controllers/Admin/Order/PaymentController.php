<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Order;

use MrJohnMain\Nina\Models\Order;
use MrJohnMain\Nina\Models\Payment;
use MrJohnMain\Nina\Http\Requests\Payment as PaymentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends \MrJohnMain\Nina\Http\Controllers\Controller
{
    /**
     * Show the FAQ dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index($order_id)
    {
        if($order = Order::find($order_id)) {
            return view('nina::admin.order.payment.index')
                        ->with('title', 'Payments')
                        ->with('order', $order)
                        ->with('payments', $order->payments);
        }
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $order_id, $payment_id)
    {
        if($order = Order::find($order_id)) {
            if($payment = $order->payments->where('id', $payment_id)->first()) {
                return view('nina::admin.order.payment.show')
                            ->with('title', 'Payment ' . $payment->reference)
                            ->with('order', $order)
                            ->with('payment', $payment);
            }
        }

        abort(404);
    }

    /**
     * Charge the order
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function refund(Request $request, $order_id)
    {
        if($order = Order::find($order_id)) {
            if($payment = $order->payments->where('id', $payment_id)->first()) {
                if($payment->refund())
                    return $this->sendSuccess('Payment has been refunded');
            }

            return $this->sendFailure();
        }

        abort(404);
    }
}
