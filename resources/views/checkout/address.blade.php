{{-- Named as on the profile form, so that both save the same way. Needs $type and $address --}}
@php($fields = [
    'line_1' => ['Address', 'address-line1', true],
    'line_2' => ['Address line 2', 'address-line2', false],
    'town' => ['Town or city', 'address-level2', true],
    'county' => ['County', 'address-level1', false],
    'postcode' => ['Postcode', 'postal-code', true],
])
{? $section = $type === 'delivery' ? 'shipping' : 'billing' ?}

@foreach($fields as $field => [$label, $autocomplete, $required])

    <div class="mb-3">
        <label for="{{ $field }}-{{ $type }}" class="form-label">{{ $label }} @if(!$required)<small class="text-muted">(optional)</small>@endif</label>
        {{-- Not required in the browser for delivery, as it would stop the form while hidden --}}
        <input type="text" id="{{ $field }}-{{ $type }}" name="{{ $field }}[{{ $type }}]" value="{{ old($field . '.' . $type, $address->$field) }}" autocomplete="{{ $section }} {{ $autocomplete }}" class="form-control @error($field . '.' . $type) is-invalid @enderror" @required($required && $type === 'billing')>
        @error($field . '.' . $type)<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

@endforeach

@if(count($countries) > 1)

    <div class="mb-3">
        <label for="country-{{ $type }}" class="form-label">Country</label>
        {!! Form::select('country[' . $type . ']', $countries, old('country.' . $type, $address->country), ['id' => 'country-' . $type, 'class' => 'form-select', 'autocomplete' => $section . ' country']) !!}
        @error('country.' . $type)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>

@else

    <input type="hidden" name="country[{{ $type }}]" value="{{ array_key_first($countries) }}">

@endif
