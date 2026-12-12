<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Localisation\Currency;
use MrJohnMain\Nina\Models\Payment;

class PaymentController extends ResourceController
{
    use \MrJohnMain\Nina\Traits\Controller\ChangesOrders;

    protected const SEARCHED = ['reference', 'provider_reference'];

    protected $default_sort_column = 'created_at';
    protected $default_sort_direction = 'desc';

    protected function query() {
        return parent::query()->with('order.user', 'user', 'currency');
    }

    protected function filters() {
        return [
            'paid' => ['Paid', fn($query) => $query->charged()],
            'unpaid' => ['Not paid', fn($query) => $query->whereNull('charged_at')],
            'refunded' => ['Refunded', fn($query) => $query->where('refunded', '>', 0)],
        ];
    }

    protected function nameOf($payment) {
        return $payment->reference;
    }

    protected function columns() {
        return [
            ['key' => 'reference', 'label' => 'Payment'],
            ['key' => 'created_at', 'label' => 'Date', 'type' => 'datetime', 'value' => fn($payment) => $payment->charged_at ?? $payment->created_at],
            ['key' => 'customer', 'label' => 'Customer', 'sortable' => false, 'value' => fn($payment) => $payment->order?->name ?: ($payment->order?->user?->name ?? $payment->user?->name)],
            ['key' => 'order', 'label' => 'Order', 'sortable' => false, 'value' => fn($payment) => $payment->order?->reference],
            ['key' => 'cost', 'label' => 'Amount', 'sortable' => false, 'value' => fn($payment) => Currency::display($payment->cost, $payment->currency)],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge', 'sortable' => false, 'value' => fn($payment) => [$payment->status, $payment->status === 'Paid' ? 'good' : 'neutral']],
        ];
    }

    protected function canEdit($payment) {
        return false;
    }

    protected function rowUrl($payment) {
        return $payment->order ? route('admin.order.show', $payment->order_id) : null;
    }

    /**
     * A payment is shown with its order
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function show(Request $request, $id)
    {
        $payment = $this->findRecord($id);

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
