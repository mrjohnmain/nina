<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Reference</th>
                <th>User</th>
                <th>Order</th>
                <th>Amount</th>
                <th>Charged</th>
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

                <tr>
                    <td>
                        {!! link_to_route('admin.payment.show', $payment->charged_at ? $payment->charged_at->format('d/m/Y H:i') : $payment->created_at->format('d/m/Y H:i') , [$payment->id], ['title' => 'Click to view payment', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}
                    </td>
                    <td>{{ $payment->reference }}</td>
                    <td>{{ $payment->user ? $payment->user->name : 'N/A' }}</td>
                    <td>{{ $payment->order ? $payment->order->reference  : 'N/A' }}</td>
                    <td>{{ $payment->currency->symbol }} {{ \App\Localisation\Currency::format($payment->cost) }}</td>
                    <td><i class="far fa-{{ $payment->charged ? 'check-' : '' }}square" title="{{ $payment->charged ? 'Charged' : 'Not Charged' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>