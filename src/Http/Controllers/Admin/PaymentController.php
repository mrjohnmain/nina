<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Payment;

class PaymentController extends Controller
{
    /**
     * Charge the payment
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function charge(Request $request, $payment_id)
    {
        if($payment = Payment::find($payment_id)) {
            if($payment->charge())
                return $this->sendSuccess('Payment has been taken');

            return $this->sendFailure('This payment has already been taken', 422);
        }

        abort(404);
    }

    /**
     * Refund the payment
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function refund(Request $request, $payment_id)
    {
        if($payment = Payment::find($payment_id)) {
            if($payment->refund())
                return $this->sendSuccess('The Payment has been refunded');

            return $this->sendFailure('Only a payment that has been taken, and not already refunded, can be refunded', 422);
        }

        abort(404);
    }
}
