{{-- Changes the currency prices are shown and charged in. Needs an $id, as a page can have several --}}
{? $currencies = Prices::available() ?}

@if($currencies->count() > 1)

    {!! Form::open(['route' => 'currency.store', 'method' => 'POST', 'class' => 'd-inline-flex currency-form']) !!}
        <label class="visually-hidden" for="{{ $id }}">Currency</label>
        <select id="{{ $id }}" name="code" class="form-select form-select-sm w-auto" autocomplete="off">
            @foreach($currencies as $currency)
                <option value="{{ $currency->code }}" @selected($currency->code === Prices::currency()->code)>{{ $currency->code }} {{ trim($currency->symbol) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-secondary ms-1 currency-submit">Change</button>
    {!! Form::close() !!}

@endif
