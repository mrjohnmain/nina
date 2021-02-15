{!! Form::open(['route' => $form->exists ? ['admin.form.update', $form->id] : ['admin.form.store'], 'method' => ($form->exists ? 'put' : 'post'), 'class' => 'form-update ajax-form', 'data-load' => '.form-list']) !!}

    {!! Form::hidden('id', $form->id, ['class' => 'id']) !!}
    {!! Form::hidden('identifier', $form->identifier, ['class' => 'identifier']) !!}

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

        <div class="tab-classic" role="tabpanel">

            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" href="#form-edit" id="form-edit-tab" data-toggle="tab" aria-controls="form-edit" aria-selected="true">Edit</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#form-fields" id="form-field-tab" data-toggle="tab" aria-controls="form-fields" aria-selected="true">Fields</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#form-blacklists" id="form-blacklist-tab" data-toggle="tab" aria-controls="form-blacklists" aria-selected="true">Blacklist</a>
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

                    <div class="form-group">

                        <label>Content</label>

                        {!! Form::textarea('content', $form->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal', 'rows' => 1, 'cols' => null]) !!}

                    </div>

                    <div class="form-group float-right">
                        <label>
                            {!! Form::hidden('active', 0) !!}
                            {!! Form::checkbox('active', 1, $form->active, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
                        </label>
                    </div>

                    <div class="form-group">
                        <label>
                            {!! Form::hidden('captcha', 0) !!}
                            {!! Form::checkbox('captcha', 1, $form->captcha, ['title' => 'Use Captcha', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '100', 'data-height' => '20', 'data-on' => 'Captcha', 'data-off' => 'Captcha', 'autocomplete' => 'off']) !!}
                        </label>
                    </div>

                    @if($form->exists)

                        <div class="form-text text-muted text-right">
                            Last updated on {{ $form->updated_at->format('d/m/Y') }}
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

                        <div class="text-right">
                            
                            {!! link_to_route('admin.form.field.create', 'Add New', [$form->id], ['title' => 'Click to create new field', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal-2']) !!}

                        </div>

                    @else

                        <div class="center form-text text-muted">You must save your new form before you can add fields to it</div>

                    @endif

                </div>

                <div class="tab-pane fade" id="form-blacklists" role="tabpanel" aria-labelledby="form-blacklist-tab">

                    <div class="blacklist-list table-responsive">
    
                        <table class="table table-bordered">

                            <thead>
                                <tr>
                                    <th>Pattern</th>
                                    <th class="narrow"></th>
                                </tr>
                            </thead>

                            <tbody>

                                @if($form->blacklists->isNotEmpty())

                                    @foreach($form->blacklists as $blacklist)

                                        @include('nina::admin.form.blacklist.edit')

                                    @endforeach

                                @else

                                    @include('nina::admin.form.blacklist.edit', ['blacklist' => new \MrJohnMain\Nina\Models\FormBlacklist])

                                @endif

                            </tbody>

                        </table>

                    </div>

                    <div class="text-right mt-2">
                        
                        {!! link_to_route('admin.form.blacklist.create', 'Add Another', [$form->id ?: 0], ['title' => 'Click to create add new blacklist', 'class' => 'form-blacklist-add']) !!}

                    </div>


                </div>

            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-right">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($form->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}