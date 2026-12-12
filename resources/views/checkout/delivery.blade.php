{{-- How it is sent, if the site has nina.commerce.delivery. Needs $delivery_methods, $delivery_method and $delivery_totals --}}
@if($delivery_methods)

    <fieldset class="mb-4">

        <legend>Delivery</legend>

        @foreach($delivery_methods as $key => $method)

            <div class="form-check checkout-delivery-method" @if(!empty($method['countries'])) data-countries="{{ implode(' ', $method['countries']) }}" @endif>
                <input type="radio" id="delivery-{{ $key }}" name="delivery_method" value="{{ $key }}" class="form-check-input checkout-delivery" data-delivery="{{ Prices::displayMinor($delivery_totals[$key]->delivery) }}" data-total="{{ Prices::displayMinor($delivery_totals[$key]->total) }}" data-vat="{{ Prices::displayMinor($delivery_totals[$key]->vat) }}" @checked($key === $delivery_method) required>
                <label for="delivery-{{ $key }}" class="form-check-label">{{ $method['name'] }}, {{ $delivery_totals[$key]->delivery ? Prices::displayMinor($delivery_totals[$key]->delivery) : 'free' }}</label>
            </div>

        @endforeach

        <p class="text-danger checkout-delivery-none d-none" role="alert">We cannot deliver to that country.</p>

        @error('delivery_method')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

    </fieldset>

@endif
