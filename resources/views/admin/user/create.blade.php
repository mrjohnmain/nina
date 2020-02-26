{!! Form::open(['route' => ['admin.user.store'], 'method' => 'post', 'class' => 'user-update ajax-form', 'data-load' => '.user-list']) !!}
    {!! Form::hidden('user_id', 0, ['class' => 'user-id']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            {!! Form::text('name', '', ['placeholder' => 'Name', 'class' => 'form-control required']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('email', '', ['placeholder' => 'Email', 'class' => 'form-control required email']) !!}

        </div>

        <div class="form-group">
            <label>Max Designs</label>

            {!! Form::selectRange('max_designs', 1, 100, config('app.default.user.max-designs'), ['class' => 'form-control max-designs']) !!}

        </div>

        <div class="form-group">
            <label>
                {!! Form::hidden('full_access', 0) !!}
                {!! Form::checkbox('full_access', 1, false, ['title' => 'Full Access']) !!}
                Full Access
            </label>
        </div>

        <div class="form-group">
            <label>
                {!! Form::hidden('admin', 0) !!}
                {!! Form::checkbox('admin', 1, false, ['title' => 'Admin']) !!}
                Admin
            </label>
        </div>

        <div class="form-group">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, true, ['title' => 'Active']) !!}
                Active
            </label>
        </div>

    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}