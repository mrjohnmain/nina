<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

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
    public function index()
    {
        return view('nina::admin.payment.index')
                    ->with('title', 'Payments')
                    ->with('payments', Payment::orderBy('created_at', 'desc')->get());

    }

    /**
     * Show the payment list.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function list()
    {
        return view('nina::admin.payment.list')
                    ->with('payments', Payment::orderBy('created_at', 'desc')->get());
    }

    /**
     * Show the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function show(Request $request, $payment_id)
    {
        if($payment = Payment::find($payment_id)) {
            return view('nina::admin.payment.show')
                        ->with('title', 'Editing ' . $payment->name)
                        ->with('payment', $payment);
        }

        abort(404);
    }

    /**
     * Edit the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function edit(Request $request, $payment_id)
    {
        if($payment = Payment::find($payment_id)) {
            return view('nina::admin.payment.edit')
                        ->with('title', 'Editing ' . $payment->name)
                        ->with('payment', $payment);
        }

        abort(404);
    }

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

            return $this->sendFailure();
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

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Update the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function update(PaymentRequest $request, $payment_id)
    {
        if($payment = Payment::find($payment_id)) {

            if($payment->update($request->all()))
                return $this->sendSuccess('The Payment has been updated');

            return $this->sendFailure();
        }

        abort(404);
    }

    /**
     * Delete the record
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function destroy(Request $request, $payment_id)
    {
        if($payment = Payment::find($payment_id)) {
            $payment->delete();

            return $this->sendSuccess('The Payment has been deleted');
        }

        abort(404);
    }
}
