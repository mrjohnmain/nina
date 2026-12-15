<div class="widget nina-app nina-form">

    @include('nina::widget.partials.bar', ['icon' => 'pen-to-square', 'title' => $form->name ?: __('nina::widget.form')])

    <div class="nina-app-body">

    {!! NoCaptcha::renderJs() !!}

    <div class="form-content">

        {!! $form->content !!}

    </div>

    {!! Form::open(['route' => ['widget.store', ['form', $form->id]], 'method' => 'post', 'class' => 'form-submit widget-form', 'data-hide-form' => 1, 'data-message-inline' => 1]) !!}

        {!! Form::text('hny', '', ['class' => 'hny']) !!}

        @foreach($form->activeFields as $field)

            <div class="mb-3">

                <label>{{ $field->name }}</label>

                @if($field->isNumeric())

                    {!! Form::number('field[' . $field->id . ']', '', $field->attributes) !!}

                @elseif($field->isEmail())

                    {!! Form::email('field[' . $field->id . ']', '', $field->attributes) !!}

                @elseif($field->isText())

                    {!! Form::text('field[' . $field->id . ']', '', $field->attributes) !!}

                @elseif($field->isTextarea())

                    {!! Form::textarea('field[' . $field->id . ']', '', $field->attributes) !!}

                @else

                    {!! Form::checkbox('field[' . $field->id . ']', 1, false, $field->attributes) !!}

                @endif

            </div>

        @endforeach

        @if($form->captcha && config('app.env') != 'local')
        
            <div class="mb-3">

                {!! NoCaptcha::display() !!}

                @if (isset($errors) && $errors->has('g-recaptcha-response'))

                    <span class="help-block">
                        <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                    </span>

                @endif

            </div>

        @endif

        <div class="text-end mt-3">

            {!! Form::submit('Submit', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    {!! Form::close() !!}

    </div>

</div>
