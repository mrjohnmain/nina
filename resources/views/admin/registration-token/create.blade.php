{!! Form::open(['route' => ['admin.registration-token.store'], 'method' => 'post', 'class' => 'registration-token-update ajax-form', 'data-load' => '.registration-token-list']) !!}
    {!! Form::hidden('code', $code) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            <label>
                Code: <strong>{{ $code }}</strong>
            </label>

        </div>

        <div class="form-group">

            {!! Form::text('email', '', ['placeholder' => 'Email', 'class' => 'form-control required email']) !!}

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}