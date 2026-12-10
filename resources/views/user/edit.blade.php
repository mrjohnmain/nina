{!! Form::open(['route' => ['user.update'], 'method' => 'put', 'class' => 'user-update ajax-form', 'data-load' => '.user-list']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            {!! Form::text('name', $user->name, ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('email', $user->email, ['placeholder' => 'Email', 'class' => 'form-control required email']) !!}

        </div>

        <div class="form-group">

            <label>Alias</label>

            {!! Form::text('alias', $user->getRawOriginal('alias'), ['placeholder' => 'Alias', 'class' => 'form-control']) !!}

        </div>

        @if($user->isAuthor())

            <div class="form-group">

                <label>Role</label>

                {!! Form::text('role', $user->role, ['placeholder' => 'Role', 'class' => 'form-control']) !!}

            </div>

        @endif

        <div class="form-group">
            <label for="current-password">Current Password <small class="text-muted">(needed to change your email address or password)</small></label>
            {!! Form::password('current_password', ['class' => 'form-control ignore', 'id' => 'current-password', 'autocomplete' => 'current-password']) !!}
        </div>

        <div class="password-container collapse" id="password-{{ $user->id }}">

            <div class="form-group">
                {!! Form::password('password', ['class' => 'form-control ignore password', 'placeholder' => 'Password']) !!}
            </div>

            <div class="form-group">
                {!! Form::password('password_confirmation', ['class' => 'form-control ignore password', 'placeholder' => 'Repeat Password']) !!}
            </div>

        </div>

        <div class="text-end mt-3 mb-3">
            <button type="button" class="btn btn-sm btn-secondary" data-bs-toggle="collapse" data-bs-target="#password-{{ $user->id }}" aria-expanded="true" aria-controls="password-{{ $user->id }}">
                <i class="fa fa-key"></i>
                Change Password
            </button>
        </div>

        <div class="form-group">

            {!! Form::text('telephone_home[billing]', $user->address_billing->telephone_home, ['placeholder' => 'Home Telephone', 'class' => 'form-control required email']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('telephone_mobile[billing]', $user->address_billing->telephone_mobile, ['placeholder' => 'Mobile Telephone', 'class' => 'form-control required email']) !!}

        </div>

        @include('nina::user.address.edit', ['user_record' => $user])

    </div>
    <div class="modal-footer">

        <div class="text-end mt-3">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Save', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}