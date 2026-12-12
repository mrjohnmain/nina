{{-- Where an order goes, shared by the customer's and the admin area's pages. Needs $order --}}
<div class="row">

    @foreach(['Billing address' => $order->billing_address, 'Delivery address' => $order->delivery_address] as $heading => $address)

        @if($address)

            <div class="col-sm-6">
                <h2 class="h6">{{ $heading }}</h2>
                <address>
                    {{ $order->name }}<br>
                    @foreach($order->addressLines($address) as $line)
                        {{ $line }}<br>
                    @endforeach
                </address>
            </div>

        @endif

    @endforeach

</div>
