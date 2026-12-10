{? $payments = \MrJohnMain\Nina\Models\Payment::all() ?}

<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th scope="col">Date</th>
                <th scope="col">Reference</th>
                <th scope="col">User</th>
                <th scope="col">Order</th>
                <th scope="col">Amount</th>
                <th scope="col">Charged</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Date</th>
                <th>Reference</th>
                <th>User</th>
                <th>Order</th>
                <th>Amount</th>
                <th>Charged</th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($payments as $payment)

                <tr href="{{ route('admin.payment.edit', [$payment->id]) }}" title="Click to view payment" class="modal-toggle" data-wide="true">
                    <td>{{ $payment->charged_at ? $payment->charged_at->format('d/m/Y H:i') : $payment->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $payment->reference }}</td>
                    <td>{{ $payment->user ? $payment->user->name : 'N/A' }}</td>
                    <td>{{ $payment->order ? $payment->order->reference  : 'N/A' }}</td>
                    <td>{{ $payment->currency->symbol }} {{ \MrJohnMain\Nina\Localisation\Currency::format($payment->cost) }}</td>
                    <td><i class="far fa-{{ $payment->charged ? 'check-' : '' }}square" title="{{ $payment->charged ? 'Charged' : 'Not Charged' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>