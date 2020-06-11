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
                    {!! Form::radio('level', 0, true, ['class' => 'form-check-input']) !!} Standard
                </label>
            </div>
            <div class="form-check-inline">
                <label class="form-check-label">
                    {!! Form::radio('level', 1, false, ['class' => 'form-check-input']) !!} Author
                </label>
            </div>
            <div class="form-check-inline">
                <label class="form-check-label">
                    {!! Form::radio('level', 2, false, ['class' => 'form-check-input']) !!} Admin
                </label>
            </div>

            @if($user->isSuper())

                <div class="form-check-inline">
                    <label class="form-check-label">
                        {!! Form::radio('level', 3, false, ['class' => 'form-check-input']) !!} Super
                    </label>
                </div> 

            @endif

        </div>

        <div class="form-group">

            @include('nina::user.address.edit', ['user_record' => new \MrJohnMain\Nina\Models\User()])

        </div>

        <div class="card form-group">

            <div class="card-header">Categories</div>

            <div class="card-body">

                <div class="select-all-container">

                     <label>
                         <input type="checkbox" class="select-all" name="select_all" /> Select All
                     </label>

                    @include('nina::admin.category.select.multi', ['categories' => Category::nested(), 'parent' => null])

                </div>

            </div>

        </div>

        <div class="margin-top clear-container">

            <div class="float-right form-group">
                <label>
                    {!! Form::hidden('active', 0) !!}
                    {!! Form::checkbox('active', 1, false, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Inactive', 'autocomplete' => 'off']) !!}
                </label>
            </div>

            @if(false)

                <div class="form-group">
                    <label>
                        {!! Form::hidden('notifications', 0) !!}
                        {!! Form::checkbox('notifications', 1, false, ['title' => 'Notifications', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '120', 'data-height' => '20', 'data-on' => 'Notifications', 'data-off' => 'Notifications', 'autocomplete' => 'off']) !!}
                    </label>
                </div>

            @endif

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}