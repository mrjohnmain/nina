{!! Form::open(['route' => ['admin.user.store'], 'method' => 'post', 'class' => 'user-update ajax-form', 'data-load' => '.user-list']) !!}
    {!! Form::hidden('user_id', 0, ['class' => 'user-id']) !!}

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

                        {!! Form::text('name', '', ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        {!! Form::text('email', '', ['placeholder' => 'Email', 'class' => 'form-control required email']) !!}

                    </div>

                    <div class="form-group">

                        {!! Form::text('telephone_home[billing]', '', ['placeholder' => 'Home Telephone', 'class' => 'form-control required email']) !!}

                    </div>

                    <div class="form-group">

                        {!! Form::text('telephone_mobile[billing]', '', ['placeholder' => 'Mobile Telephone', 'class' => 'form-control required email']) !!}

                    </div>

                    <div class="text-right form-group">

                        <div class="form-check-inline">
                            <label class="form-check-label">
                                {!! Form::radio('level', 0, true, ['class' => 'form-check-input user-level']) !!} Standard
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                                {!! Form::radio('level', 1, false, ['class' => 'form-check-input user-level']) !!} Author
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                                {!! Form::radio('level', 2, false, ['class' => 'form-check-input user-level']) !!} Admin
                            </label>
                        </div>

                        @if($user->isSuper())

                            <div class="form-check-inline">
                                <label class="form-check-label">
                                    {!! Form::radio('level', 3, false, ['class' => 'form-check-input user-level']) !!} Super
                                </label>
                            </div> 

                        @endif

                    </div>

                    @include('nina::user.address.edit', ['user_record' => new \MrJohnMain\Nina\Models\User()])

                    <div class="margin-top clear-container">

                        <div class="float-right form-group">
                            <label>
                                {!! Form::hidden('active', 0) !!}
                                {!! Form::checkbox('active', 1, false, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Inactive', 'autocomplete' => 'off']) !!}
                            </label>
                        </div>

                        <div class="form-group user-admin-notifications hidden">
                            <label>
                                {!! Form::hidden('notifications', 0) !!}
                                {!! Form::checkbox('notifications', 1, false, ['title' => 'Notifications', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '120', 'data-height' => '20', 'data-on' => 'Notifications', 'data-off' => 'Notifications', 'autocomplete' => 'off']) !!}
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
                            {!! Form::checkbox('all_categories', 1, false, ['title' => 'All Categories', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '150', 'data-height' => '20', 'data-on' => 'All Categories', 'data-off' => 'All Categories', 'autocomplete' => 'off', 'class' => 'all-categories']) !!}
                        </label>
                    </div>

                    <div class="category-container">

                        @include('nina::admin.category.select.multi', ['parent' => null])

                    </div>

                </div>

            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}