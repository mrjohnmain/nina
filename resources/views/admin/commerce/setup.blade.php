{{-- What stops the shop from selling. Needs $can_sell and $has_stock --}}
@if(!$can_sell)
    <div class="alert alert-warning">Nobody can pay yet, as Stripe has not been set up. A developer needs to set its keys.</div>
@endif

@if(!$has_stock)
    <div class="alert alert-warning">There is nothing to buy yet. <a href="{{ route('admin.product.index') }}">Give an active product a cost</a>.</div>
@endif
