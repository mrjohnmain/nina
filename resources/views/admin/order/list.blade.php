{? $orders = \MrJohnMain\Nina\Models\Order::all() ?}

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

            @foreach($orders as $order)

                <tr>
                    <td>
                        {!! link_to_route('admin.order.show', $order->charged_at ? $order->charged_at->format('d/m/Y H:i') : $order->created_at->format('d/m/Y H:i') , [$order->id], ['title' => 'Click to view order', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal-wide']) !!}
                    </td>
                    <td>{{ $order->reference }}</td>
                    <td>{{ $order->user ? $order->user->name : 'N/A' }}</td>
                    <td>{{ $order->order ? $order->order->reference  : 'N/A' }}</td>
                    <td>{{ $order->currency->symbol }} {{ \MrJohnMain\Nina\Localisation\Currency::format($order->cost) }}</td>
                    <td><i class="far fa-{{ $vat_rate->charged ? 'check-' : '' }}square" title="{{ $vat_rate->charged ? 'Charged' : 'Not Charged' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>