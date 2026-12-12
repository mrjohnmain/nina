{{-- What a basket comes to. Delivery is only known at the checkout --}}

<dl class="row mb-0 order-totals">

    <dt class="col-8">Subtotal</dt>
    <dd class="col-4 text-end">{{ Prices::displayMinor($totals->subtotal) }}</dd>

    @if($totals->discount)
        <dt class="col-8">Discount</dt>
        <dd class="col-4 text-end">-{{ Prices::displayMinor($totals->discount) }}</dd>
    @endif

    @if($delivery_methods ?? false)
        <dt class="col-8">Delivery</dt>
        <dd class="col-4 text-end order-total-delivery">{{ Prices::displayMinor($totals->delivery) }}</dd>
    @endif

    <dt class="col-8">Total</dt>
    <dd class="col-4 text-end"><strong class="order-total">{{ Prices::displayMinor($totals->total) }}</strong></dd>

    @if($totals->vat)
        <dt class="col-8 text-muted small fw-normal">Including VAT of</dt>
        <dd class="col-4 text-end text-muted small order-total-vat">{{ Prices::displayMinor($totals->vat) }}</dd>
    @endif

</dl>
