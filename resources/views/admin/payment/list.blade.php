{? $payments = \MrJohnMain\Nina\Models\Payment::with('user', 'order', 'currency')->latest('id')->get() ?}

<div class="table-responsive">
    <table class="table table-bordered admin-table" data-order='[[0, "desc"]]'>
        <thead>
            <tr>
                <th scope="col">Date</th>
                <th scope="col">Reference</th>
                <th scope="col">Customer</th>
                <th scope="col">Order</th>
                <th scope="col">Amount</th>
                <th scope="col">Status</th>
                <th scope="col">Charged</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Date</th>
                <th>Reference</th>
                <th>Customer</th>
                <th>Order</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Charged</th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($payments as $payment)

                {? $date = $payment->charged_at ?: $payment->created_at ?}

                <tr>
                    <td data-order="{{ $date->timestamp }}">{{ $date->format('d/m/Y H:i') }}</td>
                    <td>{{ $payment->reference }}</td>
                    <td>{{ $payment->order?->name ?: ($payment->user ? $payment->user->name : 'N/A') }}</td>
                    <td>
                        @if($payment->order)
                            <a href="{{ route('admin.order.show', $payment->order_id) }}">{{ $payment->order->reference }}</a>
                        @else
                            N/A
                        @endif
                    </td>
                    <td data-order="{{ $payment->cost }}">{{ \MrJohnMain\Nina\Localisation\Currency::display($payment->cost, $payment->currency) }}</td>
                    <td>{{ $payment->status }}</td>
                    <td data-order="{{ $payment->charged_at ? 1 : '' }}"><i class="far fa-{{ $payment->charged_at ? 'check-' : '' }}square" title="{{ $payment->charged_at ? 'Charged' : 'Not Charged' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>
