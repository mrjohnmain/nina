@foreach($record->allParameters() as $key => $parameter)

    {? $attributes = $parameter->required ? ['class' => 'form-control ' . $key, 'required' => 'required'] : ['class' => 'form-control ' . $key] ?}

    <div class="form-group">

        @switch($parameter->type)

            @case('number')

                <label class="col-form-label" title="{{ __($record->type . '.' . $key) }}">{{ $parameter->name }}</label>

                {!! Form::number('parameters[' . $key . ']', $parameter->value, $attributes) !!}

                @break

            @case('textarea')

                <label class="col-form-label" title="{{ __($record->type . '.' . $key) }}">{{ $parameter->name }}</label>

                {!! Form::textarea('parameters[' . $key . ']', $parameter->value, $attributes) !!}

                @break

            @case('select')

                <label class="col-form-label" title="{{ __($record->type . '.' . $key) }}">{{ $parameter->name }}</label>

                {? $attributes['placeholder'] = 'Select...' ?}

                {!! Form::select('parameters[' . $key . ']', $parameter->options, $parameter->value, $attributes) !!}

                @break

            @case('boolean')
            @case('checkbox')

                <label>
                    {!! Form::hidden('parameters[' . $key . ']', 0) !!}
                    {!! Form::checkbox('parameters[' . $key . ']', 1, $parameter->value) !!}
                    {{ $parameter->name }}
                </label>

                @break

            @case('text')
            @default

                <label class="col-form-label" title="{{ __($record->type . '.' . $key) }}">{{ $parameter->name }}</label>

                {!! Form::text('parameters[' . $key . ']', $parameter->value, $attributes) !!}

        @endswitch

    </div>

@endforeach