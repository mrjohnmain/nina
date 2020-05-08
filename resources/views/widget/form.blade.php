{!! Form::open(['route' => ['widget.store', 'form', $form->id], 'method' => 'post', 'class' => 'form-submit widget-form']) !!}

    @foreach($form->activeFields as $field)

        <div class="form-group">

            <label>{{ $field->name }}</label>

            @if($field->isText())

                {!! Form::text('field[' . $field->id . ']', '', ['placeholder' => $field->placeholder, 'class' => 'form-control', 'required' => 'required']) !!}

            @elseif($field->isTextarea())

                {!! Form::textarea('field[' . $field->id . ']', '', ['placeholder' => $field->placeholder, 'class' => 'form-control', 'required' => 'required']) !!}

            @else

                {!! Form::checkbox('field[' . $field->id . ']', 1, false, ['class' => 'form-control', 'required' => 'required']) !!}

            @endif

        </div>

    @endforeach

    <div class="text-right margin-top">

        {!! Form::submit('Submit', ['class' => 'btn btn-md btn-primary']) !!}

    </div>

{!! Form::close() !!}