<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Models\Payment;

class PaymentController extends Controller
{
    use \MrJohnMain\Nina\Traits\Controller\ChangesOrders;

    /**
     * A payment is shown with its order
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function show(Request $request, $payment_id)
    {
        $payment = Payment::findOrFail($payment_id);

        return $payment->order_id ? redirect()->route('admin.order.show', $payment->order_id) : redirect()->route('admin.payment.index');
    }

    /**
     * Record that the payment was taken outside the site
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function charge(Request $request, $payment_id)
    {
        if(Payment::findOrFail($payment_id)->charge()) {
            return $this->sendSuccess('Payment has been taken');
        }

        return $this->sendFailure('This payment has already been taken, or is being made through Stripe', 422);
    }

    /**
     * Refund some or all of the payment
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refund(Request $request, Checkout $checkout, $payment_id)
    {
        $payment = Payment::findOrFail($payment_id);
        $request->validate(['amount' => 'nullable|numeric|gt:0']);

        return $this->attemptChange(fn() => $checkout->refund($payment, $request->input('amount')), 'The payment has been refunded');
    }
}
