{{-- Says it in words as well as colour. Needs $status, as low or sold-out --}}
<small class="stock-status">
    @if($status === 'sold-out')
        <i class="fas fa-circle-xmark" aria-hidden="true"></i> Sold out
    @else
        <i class="fas fa-triangle-exclamation" aria-hidden="true"></i> Low
    @endif
</small>
