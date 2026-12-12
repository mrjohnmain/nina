{{-- Adds a voucher, or shows the one being used. Needs $basket --}}
@if($basket->voucher_id)

    {!! Form::open(['route' => 'basket.voucher.destroy', 'method' => 'DELETE', 'class' => 'my-3 basket-voucher']) !!}
        @if($basket->voucher_problem)
            <span class="text-danger" role="alert">{{ $basket->voucher_problem }}</span>
        @else
            Voucher {{ $basket->voucher->reference }}, {{ $basket->voucher->summary(Prices::currency()) }}
        @endif
        <button type="submit" class="btn btn-sm btn-link">Remove voucher</button>
    {!! Form::close() !!}

@else

    {!! Form::open(['route' => 'basket.voucher.store', 'method' => 'POST', 'class' => 'd-flex my-3 basket-voucher']) !!}
        <label class="visually-hidden" for="voucher-code">Voucher code</label>
        <input type="text" id="voucher-code" name="code" value="{{ old('code') }}" placeholder="Voucher code" class="form-control form-control-sm me-2" autocomplete="off" required>
        <button type="submit" class="btn btn-sm btn-secondary text-nowrap">Add voucher</button>
    {!! Form::close() !!}

@endif
