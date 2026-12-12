{? $orders = \MrJohnMain\Nina\Models\Order::all() ?}

<div class="table-responsive">
    <table class="table table-bordered admin-table">
        <thead>
            <tr>
                <th scope="col">Date</th>
                <th scope="col">Reference</th>
                <th scope="col">User</th>
                <th scope="col">Amount</th>
                <th scope="col">Charged</th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <th>Date</th>
                <th>Reference</th>
                <th>User</th>
                <th>Amount</th>
                <th>Charged</th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($orders as $order)

                <tr>
                    <td>
                        {{ $order->charged_at ? $order->charged_at->format('d/m/Y H:i') : $order->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td>{{ $order->reference }}</td>
                    <td>{{ $order->user ? $order->user->name : 'N/A' }}</td>
                    <td>{{ $order->currency?->symbol }} {{ \MrJohnMain\Nina\Localisation\Currency::format($order->cost) }}</td>
                    <td><i class="far fa-{{ $order->charged_at ? 'check-' : '' }}square" title="{{ $order->charged_at ? 'Charged' : 'Not Charged' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>