{!! Form::open(['route' => ['admin.user.update', $user->id], 'method' => 'put', 'class' => 'user-update ajax-form', 'data-load' => '.user-list']) !!}
    {!! Form::hidden('user_id', $user->id, ['class' => 'user-id']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            {!! Form::text('name', $user->name, ['placeholder' => 'Name', 'class' => 'form-control required']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('email', $user->email, ['placeholder' => 'Email', 'class' => 'form-control required email']) !!}

        </div>

        <div class="form-group">
            <label>Max Designs ({{ $user->designs()->active()->count() }} Active) </label>

            {!! Form::selectRange('max_designs', 1, 100, $user->max_designs, ['class' => 'form-control max-designs']) !!}

        </div>

        <div class="password-container collapse" id="password-{{ $user->id }}">

            <div class="form-group">
                {!! Form::password('password1', ['class' => 'form-control password1 ignore password', 'id' => 'password1', 'placeholder' => 'Password']) !!}
            </div>

            <div class="form-group">
                {!! Form::password('password2', ['class' => 'form-control password2 ignore password', 'id' => 'password2', 'placeholder' => 'Repeat Password']) !!}
            </div>

        </div>

        <div class="text-right margin-top">
            <button type="button" class="btn btn-sm btn-secondary" data-toggle="collapse" data-target="#password-{{ $user->id }}" aria-expanded="true" aria-controls="password-{{ $user->id }}">
                <i class="fa fa-key"></i>
                Change Password
            </button>
        </div>

        <div class="form-group">
            <label>
                {!! Form::hidden('full_access', 0) !!}
                {!! Form::checkbox('full_access', 1, $user->full_access, ['title' => 'Full Access']) !!}
                Full Access
            </label>
        </div>

        <div class="form-group">
            <label>
                {!! Form::hidden('admin', 0) !!}
                {!! Form::checkbox('admin', 1, $user->admin, ['title' => 'Admin']) !!}
                Admin
            </label>
        </div>

        <div class="form-group">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $user->active, ['title' => 'Active']) !!}
                Active
            </label>
        </div>

    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Update', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}