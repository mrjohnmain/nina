@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container order-listing-container">

    <h1>{{ $title }}</h1>

    @if($orders->isNotEmpty())

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Order</th>
                        <th scope="col">Date</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><a href="{{ route('order.show', $order->reference) }}">{{ $order->reference }}</a></td>
                            <td>{{ $order->ordered_at->format('d/m/Y') }}</td>
                            <td>{{ $order->status }}</td>
                            <td class="text-end">{{ $order->display($order->cost) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {!! $orders->links() !!}

    @else

        <p>You have not ordered anything yet.</p>

    @endif

</div>

@endsection
