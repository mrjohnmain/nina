{!! Form::open(['route' => $registration_token->exists ? ['admin.registration-token.update', $registration_token->id] : ['admin.registration-token.store'], 'method' => ($registration_token->exists ? 'put' : 'post'), 'class' => 'registration-token-update ajax-form', 'data-load' => '.registration-token-list']) !!}

    {!! Form::hidden('id', $registration_token->id) !!}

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

        <div class="form-group">

            <label>Email Address</label>

            {!! Form::text('email', $registration_token->email, ['placeholder' => 'Email Address', 'class' => 'form-control', 'required' => 'required', 'email' => 'email']) !!}

        </div>

        <div class="form-group">

            <label>Expiry Date</label>

            <div class="input-group date datepicker">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                </div>
                {!! Form::text('expires_at', $registration_token->exists ? $registration_token->expires_at->format('d/m/Y') : now()->addDay(3)->format('d/m/Y'), ['placeholder' => 'Expiry Date', 'class' => 'form-control', 'required' => 'required']) !!}
            </div>

        </div>

        <div class="text-end form-group">

            <label class="strong">Admin Level</label>

            <div>

                <div class="form-check-inline">
                    <label class="form-check-label">
                        {!! Form::radio('level', 0, ($registration_token->level == 0), ['class' => 'form-check-input']) !!} Standard
                    </label>
                </div>
                <div class="form-check-inline">
                    <label class="form-check-label">
                        {!! Form::radio('level', 1, ($registration_token->level == 1), ['class' => 'form-check-input']) !!} Author
                    </label>
                </div>
                <div class="form-check-inline">
                    <label class="form-check-label">
                        {!! Form::radio('level', 2, ($registration_token->level == 2), ['class' => 'form-check-input']) !!} Admin
                    </label>
                </div>

                @if($user->isSuper())

                    <div class="form-check-inline">
                        <label class="form-check-label">
                            {!! Form::radio('level', 3, ($registration_token->level == 3), ['class' => 'form-check-input']) !!} Super
                        </label>
                    </div> 

                @endif

            </div>

        </div>

        <div class="clear-container">

            <label>Categories</label>

            <div class="form-group float-end">
                <label>
                    {!! Form::hidden('all_categories', 0) !!}
                    {!! Form::checkbox('all_categories', 1, $registration_token->all_categories, ['title' => 'All Categories', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '150', 'data-height' => '20', 'data-on' => 'All Categories', 'data-off' => 'All Categories', 'autocomplete' => 'off', 'class' => 'all-categories']) !!}
                </label>
            </div>

            <div class="category-container {{ $registration_token->all_categories ? 'hidden' : '' }}">

                @include('nina::admin.category.select.multi', ['parent' => $registration_token])

            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="post-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($registration_token->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}