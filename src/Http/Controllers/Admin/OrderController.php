<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Checkout;
use MrJohnMain\Nina\Localisation\Currency;
use MrJohnMain\Nina\Models\Order;

class OrderController extends ResourceController
{
    use \MrJohnMain\Nina\Traits\Controller\ChangesOrders;
    use \MrJohnMain\Nina\Traits\Controller\ShowsDetails;

    protected const SEARCHED = ['reference', 'name', 'email'];

    protected $default_sort_column = 'created_at';
    protected $default_sort_direction = 'desc';

    protected function query() {
        return parent::query()->with('currency', 'user');
    }

    protected function filters() {
        return [
            'send' => ['To send', fn($query) => $query->new()],
            'shipped' => ['Shipped', fn($query) => $query->whereNotNull('shipped_at')],
            'unpaid' => ['Not paid', fn($query) => $query->whereNull('charged_at')->whereNull('cancelled_at')],
            'cancelled' => ['Cancelled', fn($query) => $query->whereNotNull('cancelled_at')],
        ];
    }

    protected function nameOf($order) {
        return $order->reference;
    }

    protected function columns() {
        return [
            ['key' => 'reference', 'label' => 'Order'],
            ['key' => 'created_at', 'label' => 'Date', 'type' => 'datetime', 'value' => fn($order) => $order->ordered_at ?? $order->created_at],
            ['key' => 'name', 'label' => 'Customer', 'value' => fn($order) => $order->name ?: $order->user?->name],
            ['key' => 'cost', 'label' => 'Amount', 'sortable' => false, 'value' => fn($order) => $order->display($order->cost)],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge', 'sortable' => false, 'value' => fn($order) => $this->status($order)],
        ];
    }

    protected function status($order) {
        return [$order->status, ['Shipped' => 'good', 'Paid' => 'info'][$order->status] ?? 'neutral'];
    }

    protected function canEdit($order) {
        return false;
    }

    protected function canDelete($order) {
        return false;
    }

    protected function rowUrl($order) {
        return $this->to('show', $order);
    }

    protected function actions($order = null) {
        if(!$order || $order->cancelled_at || $order->shipped_at) {
            return [];
        }

        return array_values(array_filter([
            $order->charged_at ? $this->action('Mark as shipped', 'truck', route('admin.order.ship', $order->id), ['style' => 'primary', 'confirm' => 'Mark this order as shipped, and email the customer?']) : null,
            !$order->charged_at && !$order->payments()->awaitingStripe()->exists() ? $this->action('Mark as paid', 'money-bill', route('admin.order.charge', $order->id), ['confirm' => 'Mark this order as paid outside this site? This takes no money.']) : null,
            $this->action($order->charged_at ? 'Cancel and refund' : 'Cancel order', 'ban', route('admin.order.cancel', $order->id), ['style' => 'danger', 'confirm' => $order->charged_at ? 'Cancel this order, returning everything the customer paid?' : 'Cancel this order?']),
        ]));
    }

    /**
     * Show the order
     *
     * @return \Inertia\Response
     */
    public function show(Request $request, $id)
    {
        $order = $this->findRecord($id);
        $email = $order->routeNotificationForMail();
        $parameters = $this->parameterFields($order);

        return $this->details('Order ' . $order->reference, [
            'back' => ['Orders', $this->to('index')],
            'badge' => $this->status($order),
            'actions' => $this->actions($order),
            'blocks' => [
                $this->items($order),
                ...$order->payments->map(fn($payment) => $this->payment($order, $payment)),
                $order->payments->isEmpty() ? $this->notice($order->cost > 0 ? 'There are no payments through this site.' : 'There was nothing to pay.') : null,
                $parameters ? $this->formBlock('More details', route('admin.order.parameters', $order->id), $parameters, ['method' => 'put']) : null,
                $this->detailList('Customer', [
                    'Name' => ($order->name ?: $order->user?->name) . ($order->user_id ? '' : ' (no account)'),
                    'Email' => $email ? [$email, 'mailto:' . $email] : null,
                    'Telephone' => $order->telephone,
                    'Billing address' => $this->address($order, $order->billing_address),
                    'Delivery address' => $this->address($order, $order->delivery_address),
                    'Currency' => $order->currency && !$order->currency->is_main ? $order->currency->code . ', at ' . (float) $order->exchange_rate . ' to the ' . Currency::code() : null,
                ], true),
                $this->detailList('Progress', ['Started' => $order->created_at, 'Ordered' => $order->ordered_at, 'Paid' => $order->charged_at, 'Shipped' => $order->shipped_at, 'Cancelled' => $order->cancelled_at], true),
            ],
        ]);
    }

    protected function address($order, $address) {
        return $address ? implode("\n", $order->addressLines($address)) : null;
    }

    protected function items($order) {
        $totals = collect([
            'Discount' . ($order->voucher ? ' (' . $order->voucher->reference . ')' : '') => $order->discount > 0 ? '-' . $order->display($order->discount) : null,
            $order->delivery_method ?: 'Delivery' => $order->delivery_method ? $order->display($order->delivery) : null,
            'Total' => $order->display($order->cost),
            'Including VAT of' => $order->vat > 0 ? $order->display($order->vat) : null,
            'Refunded' => $order->refunded > 0 ? $order->display($order->refunded) : null,
        ])->filter(fn($value) => $value !== null);

        return [
            'type' => 'table',
            'title' => 'Items',
            'headings' => ['Item', 'Price', 'Quantity', 'Total'],
            'rows' => $order->items->map(fn($item) => [$item->name, $order->display($item->cost), (string) $item->quantity, $order->display($item->cost * $item->quantity)]),
            'totals' => $totals->map(fn($value, $name) => [$name, $value])->values(),
        ];
    }

    /** With a form to refund it, if there is anything left to */
    protected function payment($order, $payment) {
        $details = $this->detailList('Payment ' . $payment->reference, [
            'Amount' => $order->display($payment->cost),
            'Status' => $payment->status,
            'Refunded' => $payment->refunded > 0 ? $order->display($payment->refunded) : null,
            'Stripe reference' => $payment->provider_reference,
        ]);

        if(!$payment->charged_at || $payment->refunded_at) {
            return $details;
        }

        $decimals = Currency::decimals($payment->currency);
        $left = number_format($payment->cost - $payment->refunded, $decimals, '.', '');

        return ['form' => $this->formBlock(null, route('admin.order.payment.refund', [$order->id, $payment->id]), [
            $this->field('amount', 'Amount to refund', 'number', $left, ['required' => true, 'min' => 10 ** -$decimals, 'max' => $left, 'step' => 10 ** -$decimals]),
        ], ['submit' => 'Refund', 'style' => 'danger', 'confirm' => 'Return this much to the customer? It cannot be undone.'])] + $details;
    }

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
