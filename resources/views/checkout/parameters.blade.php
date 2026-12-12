{{-- What the site's nina.json asks for with an order --}}
{? $questions = \MrJohnMain\Nina\Library\Parameter::definitions('order')->filter(fn($parameter) => !empty($parameter->checkout)) ?}

@if($questions->isNotEmpty())

    <fieldset class="mb-4">

        <legend>About your order</legend>

        @foreach($questions as $key => $parameter)

            {? $id = 'parameter-' . $key ?}
            {? $value = old('parameters.' . $key, $parameter->default ?? null) ?}
            {? $invalid = $errors->has('parameters.' . $key) ? ' is-invalid' : '' ?}

            <div class="mb-3">

                @if(in_array($parameter->type, ['checkbox', 'boolean']))

                    <input type="hidden" name="parameters[{{ $key }}]" value="0">
                    <div class="form-check">
                        <input type="checkbox" id="{{ $id }}" name="parameters[{{ $key }}]" value="1" class="form-check-input{{ $invalid }}" @checked($value)>
                        <label for="{{ $id }}" class="form-check-label">{{ $parameter->name }}</label>
                    </div>

                @else

                    <label for="{{ $id }}" class="form-label">{{ $parameter->name }} @if(!$parameter->required)<small class="text-muted">(optional)</small>@endif</label>

                    @if($parameter->type === 'textarea')
                        <textarea id="{{ $id }}" name="parameters[{{ $key }}]" class="form-control{{ $invalid }}" @required($parameter->required)>{{ $value }}</textarea>
                    @elseif($parameter->type === 'select')
                        <select id="{{ $id }}" name="parameters[{{ $key }}]" class="form-select{{ $invalid }}" @required($parameter->required)>
                            <option value="">Select...</option>
                            @foreach($parameter->options as $option => $name)
                                <option value="{{ $option }}" @selected((string) $option === (string) $value)>{{ $name }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="{{ $parameter->type }}" id="{{ $id }}" name="parameters[{{ $key }}]" value="{{ $value }}" class="form-control{{ $invalid }}" @if($parameter->type === 'number') step="any" @endif @required($parameter->required)>
                    @endif

                @endif

                @if(!empty($parameter->help))<div class="form-text">{{ $parameter->help }}</div>@endif

                @error('parameters.' . $key)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

            </div>

        @endforeach

    </fieldset>

@endif
