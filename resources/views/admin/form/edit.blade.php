{!! Form::open(['route' => $form->exists ? ['admin.form.update', $form->id] : ['admin.form.store'], 'method' => ($form->exists ? 'put' : 'post'), 'class' => 'form-update ajax-form', 'data-load' => '.form-list']) !!}

    {!! Form::hidden('id', $form->id, ['class' => 'id']) !!}
    {!! Form::hidden('identifier', $form->identifier, ['class' => 'identifier']) !!}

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

        <div class="tab-classic" role="tabpanel">

            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-target="#form-edit" id="form-edit-tab" data-bs-toggle="tab" aria-controls="form-edit" aria-selected="true">Edit</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#form-fields" id="form-field-tab" data-bs-toggle="tab" aria-controls="form-fields" aria-selected="true">Fields</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#form-blacklists" id="form-blacklist-tab" data-bs-toggle="tab" aria-controls="form-blacklists" aria-selected="true">Blacklist</a>
                </li>
            </ul>

            <div class="tab-content reference-source-container">

                <div class="tab-pane fade show active" id="form-edit" role="tabpanel" aria-labelledby="form-edit-tab">

                    <div class="form-group">

                        <label>Name</label>

                        {!! Form::text('name', $form->name, ['placeholder' => 'Name', 'class' => 'form-control ' . ($form->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        <label>Reference</label>

                        {!! Form::text('reference', $form->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($form->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

                    </div>

                    <div class="form-group mb-2">

                        <label>Content</label>

                        {!! Form::textarea('content', $form->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal', 'rows' => 1, 'cols' => null]) !!}

                    </div>

                    <div class="form-group float-end">
                        <div class="form-check form-switch">
                            {!! Form::hidden('active', 0) !!}
                            {!! Form::checkbox('active', 1, $form->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="form-check form-switch">
                            {!! Form::hidden('captcha', 0) !!}
                            {!! Form::checkbox('captcha', 1, $form->captcha, ['class' => 'form-check-input', 'title' => 'Use Captcha', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Captcha']) !!}
<label class="form-check-label ms-2">Captcha</label>
                        </div>
                    </div>

                    @if($form->exists)

                        <div class="form-text text-muted text-end">
                            Last updated on {{ $form->updated_at_date_formatted }}
                        </div>

                    @endif

                </div>

                <div class="tab-pane fade" id="form-fields" role="tabpanel" aria-labelledby="form-field-tab">

                    @if($form->exists)

                        <div class="field-list" data-url="{{ route('admin.form.field.list', $form->id) }}">

                            @include('nina::admin.form.field.list')

                        </div>

                        <div class="form-text text-muted">
                            Drag fields to re-order
                        </div>

                        <div class="text-end">
                            
                            {!! link_to_route('admin.form.field.create', 'Add New', [$form->id], ['title' => 'Click to create new field', 'class' => 'modal-toggle', 'data-bs-toggle' => 'modal']) !!}

                        </div>

                    @else

                        <div class="center form-text text-muted">You must save your new form before you can add fields to it</div>

                    @endif

                </div>

                <div class="tab-pane fade" id="form-blacklists" role="tabpanel" aria-labelledby="form-blacklist-tab">

                    {!! Form::hidden('blacklist_submitted', 1) !!}

                    <ul class="blacklist-list list-unstyled">

                        @if($form->blacklists->isNotEmpty())

                            @foreach($form->blacklists as $blacklist)

                                @include('nina::admin.form.blacklist.edit')

                            @endforeach

                        @endif

                    </ul>

                    <div class="text-end mt-2">
                        
                        {!! link_to_route('admin.form.blacklist.create', 'Add Another', [$form->id ?: 0], ['title' => 'Click to add new blacklist', 'class' => 'form-blacklist-add']) !!}

                    </div>

                </div>

            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($form->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}