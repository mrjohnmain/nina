{{-- Orders paid for and not sent, oldest first. Needs $to_send and $to_send_count --}}
@if($to_send->isNotEmpty())

    <div class="table-responsive">
        <table class="table mb-2">
            <thead>
                <tr>
                    <th scope="col">Order</th>
                    <th scope="col">Customer</th>
                    <th scope="col">Paid</th>
                    <th scope="col" class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($to_send as $order)
                    <tr>
                        <td><a href="{{ route('admin.order.show', $order->id) }}">{{ $order->reference }}</a></td>
                        <td>{{ $order->name }}</td>
                        <td>{{ $order->charged_at->diffForHumans() }}</td>
                        <td class="text-end">{{ $order->display($order->cost) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($to_send_count > $to_send->count())
        <p class="mb-0"><a href="{{ route('admin.order.index') }}">{{ number_format($to_send_count - $to_send->count()) }} more</a></p>
    @endif

@else

    <p class="text-muted mb-0">Everything paid for has been sent.</p>

@endif
