{!! Form::open(['route' => ['admin.user.update', $user_record->id], 'method' => 'put', 'class' => 'user-update ajax-form', 'data-load' => '.user-list']) !!}

    {!! Form::hidden('id', $user_record->id, ['class' => 'user-id']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" href="#user-detail" id="user-detail-tab" data-toggle="tab" aria-controls="user-detail" aria-selected="true">Details</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#user-category" id="user-category-tab" data-toggle="tab" aria-controls="user-category" aria-selected="true">Categories</a>
            </li>
        </ul>

        <div class="tab-content">

            <div class="tab-pane fade show active" id="user-detail" role="tabpanel" aria-labelledby="user-detail-tab">

                <div class="card-body">

                    <div class="form-group">

                        {!! Form::text('name', $user_record->name, ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        {!! Form::text('email', $user_record->email, ['placeholder' => 'Email', 'class' => 'form-control required email']) !!}

                    </div>

                    <div class="password-container collapse" id="password-{{ $user_record->id }}">

                        <div class="form-group">
                            {!! Form::password('password1', ['class' => 'form-control password1 ignore password', 'id' => 'password1', 'placeholder' => 'Password']) !!}
                        </div>

                        <div class="form-group">
                            {!! Form::password('password2', ['class' => 'form-control password2 ignore password', 'id' => 'password2', 'placeholder' => 'Repeat Password']) !!}
                        </div>

                    </div>

                    <div class="text-right margin-top margin-bottom">
                        <button type="button" class="btn btn-sm btn-secondary" data-toggle="collapse" data-target="#password-{{ $user_record->id }}" aria-expanded="true" aria-controls="password-{{ $user_record->id }}">
                            <i class="fa fa-key"></i>
                            Change Password
                        </button>
                    </div>

                    <div class="form-group">

                        {!! Form::text('telephone_home[billing]', $user_record->address_billing->telephone_home, ['placeholder' => 'Home Telephone', 'class' => 'form-control required email']) !!}

                    </div>

                    <div class="form-group">

                        {!! Form::text('telephone_mobile[billing]', $user_record->address_billing->telephone_mobile, ['placeholder' => 'Mobile Telephone', 'class' => 'form-control required email']) !!}

                    </div>

                    <div class="text-right form-group">
                        <div class="form-check-inline">
                            <label class="form-check-label">
                                {!! Form::radio('level', 0, $user_record->isStandard(), ['class' => 'form-check-input user-level']) !!} Standard
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                                {!! Form::radio('level', 1, $user_record->isAuthor(), ['class' => 'form-check-input user-level']) !!} Author
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                                {!! Form::radio('level', 2, $user_record->isAdmin(), ['class' => 'form-check-input user-level']) !!} Admin
                            </label>
                        </div>

                        @if($user->isSuper())

                            <div class="form-check-inline">
                                <label class="form-check-label">
                                    {!! Form::radio('level', 3, $user_record->isSuper(), ['class' => 'form-check-input user-level']) !!} Super
                                </label>
                            </div> 

                        @endif

                    </div>

                    @include('nina::user.address.edit')

                    <div class="margin-top clear-container">

                        <div class="float-right form-group">
                            <label>
                                {!! Form::hidden('active', 0) !!}
                                {!! Form::checkbox('active', 1, $user_record->active, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Inactive', 'autocomplete' => 'off']) !!}
                            </label>
                        </div>

                        <div class="form-group user-admin-notifications {{ $user_record->isAdmin() ? '' : 'hidden' }}">
                            <label>
                                {!! Form::hidden('notifications', 0) !!}
                                {!! Form::checkbox('notifications', 1, $user_record->notifications, ['title' => 'Notifications', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '120', 'data-height' => '20', 'data-on' => 'Notifications', 'data-off' => 'Notifications', 'autocomplete' => 'off']) !!}
                            </label>
                        </div>

                    </div>

                </div>

            </div>

            <div class="tab-pane fade" id="user-category" role="tabpanel" aria-labelledby="user-category-tab">

                <div class="card-body clear-container">

                    <div class="form-group float-right">
                        <label>
                            {!! Form::hidden('all_categories', 0) !!}
                            {!! Form::checkbox('all_categories', 1, $user_record->all_categories, ['title' => 'All Categories', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '150', 'data-height' => '20', 'data-on' => 'All Categories', 'data-off' => 'All Categories', 'autocomplete' => 'off', 'class' => 'all-categories']) !!}
                        </label>
                    </div>

                    <div class="category-container {{ $user_record->all_categories ? 'hidden' : '' }}">

                        @include('nina::admin.category.select.multi', ['parent' => $user_record])

                    </div>

                </div>

            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Update', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}