{!! Form::open(['route' => $user->exists ? ['admin.user.update', $user->id] : ['admin.user.store'], 'method' => ($user->exists ? 'put' : 'post'), 'class' => 'user-update ajax-form', 'data-load' => '.user-list']) !!}

    {!! Form::hidden('id', $user->id, ['class' => 'user-id']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="tab-classic">

            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-target="#user-detail" id="user-detail-tab" data-bs-toggle="tab" aria-controls="user-detail" aria-selected="true">Details</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#user-category" id="user-category-tab" data-bs-toggle="tab" aria-controls="user-category" aria-selected="true">Categories</a>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active" id="user-detail" role="tabpanel" aria-labelledby="user-detail-tab">

                    <div class="form-group">

                        <label>Name</label>

                        {!! Form::text('name', $user->name, ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        <label>Email Address</label>

                        {!! Form::text('email', $user->email, ['placeholder' => 'Email Address', 'class' => 'form-control required email']) !!}

                    </div>

                    <div class="form-group">

                        <label>Alias</label>

                        {!! Form::text('alias', $user->getRawOriginal('alias'), ['placeholder' => 'Alias', 'class' => 'form-control']) !!}

                    </div>

                    <div class="form-group">

                        <label>Role</label>

                        {!! Form::text('role', $user->role, ['placeholder' => 'Role', 'class' => 'form-control']) !!}

                    </div>

                    @if($user->exists)

                        <div class="password-container collapse" id="password-{{ $user->id }}">

                            <label>Password</label>

                            <div class="form-group">
                                {!! Form::password('password', ['class' => 'form-control password', 'placeholder' => 'Password']) !!}
                            </div>

                            <label>Repeat Password</label>

                            <div class="form-group">
                                {!! Form::password('password_confirmation', ['class' => 'form-control password-confirmation', 'placeholder' => 'Repeat Password']) !!}
                            </div>

                        </div>

                        <div class="text-end mt-3 mb-3">
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-toggle="collapse" data-bs-target="#password-{{ $user->id }}" aria-expanded="true" aria-controls="password-{{ $user->id }}">
                                <i class="fa fa-key"></i>
                                Change Password
                            </button>
                        </div>

                    @endif

                    <div class="form-group">

                        <label>Home Telephone</label>

                        {!! Form::text('telephone_home[billing]', $user->address_billing->telephone_home, ['placeholder' => 'Home Telephone', 'class' => 'form-control required email']) !!}

                    </div>

                    <div class="form-group">

                        <label>Mobile Telephone</label>

                        {!! Form::text('telephone_mobile[billing]', $user->address_billing->telephone_mobile, ['placeholder' => 'Mobile Telephone', 'class' => 'form-control required email']) !!}

                    </div>

                    <div class="text-end form-group">

                        <label class="strong">Admin Level</label>

                        <div>

                            <div class="form-check-inline">
                                <label class="form-check-label">
                                    {!! Form::radio('level', 0, $user->isStandard(), ['class' => 'form-check-input user-level']) !!} Standard
                                </label>
                            </div>
                            <div class="form-check-inline">
                                <label class="form-check-label">
                                    {!! Form::radio('level', 1, $user->isAuthor(), ['class' => 'form-check-input user-level']) !!} Author
                                </label>
                            </div>
                            <div class="form-check-inline">
                                <label class="form-check-label">
                                    {!! Form::radio('level', 2, $user->isAdmin(), ['class' => 'form-check-input user-level']) !!} Admin
                                </label>
                            </div>

                            @if($user->isSuper())

                                <div class="form-check-inline">
                                    <label class="form-check-label">
                                        {!! Form::radio('level', 3, $user->isSuper(), ['class' => 'form-check-input user-level']) !!} Super
                                    </label>
                                </div> 

                            @endif

                        </div>

                    </div>

                    @include('nina::user.address.edit', ['user_record' => $user])

                    <div class="mt-3 clear-container">

                        <div class="float-end form-group">
                            <div class="form-check form-switch">
                                {!! Form::hidden('active', 0) !!}
                                {!! Form::checkbox('active', 1, $user->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
                            </div>
                        </div>

                        <div class="form-group user-admin-notifications {{ $user->isAdmin() ? '' : 'hidden' }}">
                            <div class="form-check form-switch">
                                {!! Form::hidden('notifications', 0) !!}
                                {!! Form::checkbox('notifications', 1, $user->notifications, ['class' => 'form-check-input', 'title' => 'Notifications', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Notifications']) !!}
<label class="form-check-label ms-2">Notifications</label>
                            </div>
                        </div>

                    </div>

                    @include('nina::common.parameter', ['record' => $user])

                    @include('nina::common.permission', ['record' => $user])

                </div>

                <div class="tab-pane fade" id="user-category" role="tabpanel" aria-labelledby="user-category-tab">

                    <div class="clear-container">

                        <div class="form-group float-end">
                            <div class="form-check form-switch">
                                {!! Form::hidden('all_categories', 0) !!}
                                {!! Form::checkbox('all_categories', 1, $user->all_categories, ['title' => 'All Categories', 'autocomplete' => 'off', 'class' => 'form-check-input all-categories', 'role' => 'switch', 'aria-label' => 'All Categories']) !!}
<label class="form-check-label ms-2">All Categories</label>
                            </div>
                        </div>

                        <div class="category-container {{ $user->all_categories ? 'hidden' : '' }}">

                            @include('nina::admin.category.select.multi', ['parent' => $user])

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-end mt-3">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($user->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}