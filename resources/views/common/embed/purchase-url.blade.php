@if($parent->activePurchaseUrls()->count())

    <div class="purchase-url-container">

        @foreach($product->activePurchaseUrls as $purchase_url)

            {!! link_to($purchase_url->url, $purchase_url->label, ['class' => 'btn btn-md btn-primary', 'target' => '_BLANK']) !!}

        @endforeach

    </div>

@endif