{? $orders = \MrJohnMain\Nina\Models\Order::with('user', 'currency', 'payments')->latest('id')->get() ?}

<div class="table-responsive">
    <table class="table table-bordered admin-table" data-order='[[0, "desc"]]'>
        <thead>
            <tr>
                <th scope="col">Date</th>
                <th scope="col">Reference</th>
                <th scope="col">Customer</th>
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
                <th>Amount</th>
                <th>Status</th>
                <th>Charged</th>
            </tr>
        </tfoot>
        <tbody>

            @foreach($orders as $order)

                {? $date = $order->ordered_at ?: $order->created_at ?}

                <tr href="{{ route('admin.order.show', $order->id) }}" class="navigate clickable" title="Click to view order">
                    <td data-order="{{ $date->timestamp }}">{{ $date->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('admin.order.show', $order->id) }}">{{ $order->reference }}</a></td>
                    <td>{{ $order->name ?: ($order->user ? $order->user->name : 'N/A') }}</td>
                    <td data-order="{{ $order->cost }}">{{ $order->display($order->cost) }}</td>
                    <td>{{ $order->status }}</td>
                    <td data-order="{{ $order->charged_at ? 1 : '' }}"><i class="far fa-{{ $order->charged_at ? 'check-' : '' }}square" title="{{ $order->charged_at ? 'Charged' : 'Not Charged' }}"></i>
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>
