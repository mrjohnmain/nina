{!! Form::open(['route' => ['widget.store', ['poll', $poll->id]], 'method' => 'post', 'data-poll-form' => 1, 'class' => 'd-grid gap-3']) !!}

    <fieldset class="d-grid gap-2">
        <legend class="fs-5 fw-bold mb-1">{{ $poll->question }}</legend>

        @foreach($poll->options as $option)
            <label class="nina-poll-option" for="nina-poll-{{ $poll->id }}-{{ $option->id }}">
                <input class="form-check-input" type="radio" name="option" value="{{ $option->id }}" id="nina-poll-{{ $poll->id }}-{{ $option->id }}" required>
                <span>{{ $option->name }}</span>
            </label>
        @endforeach
    </fieldset>

    <p class="text-danger small mb-0" data-poll-error role="alert" hidden></p>

    <div><button class="btn btn-primary" type="submit"><i class="fa-solid fa-check me-1" aria-hidden="true"></i>{{ __('nina::poll.vote') }}</button></div>

{!! Form::close() !!}
