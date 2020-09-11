{!! Form::open(['route' => ['admin.page.store'], 'method' => 'post', 'class' => 'page-update reference-source-container ajax-form', 'data-load' => '.page-list']) !!}

    {!! Form::hidden('identifier', $page->identifier) !!}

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

        <div class="form-group">

            {!! Form::text('name', '', ['placeholder' => 'Name', 'class' => 'form-control reference-source', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('reference', '', ['placeholder' => 'Reference', 'class' => 'form-control reference-generate', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::textarea('content', '', ['placeholder' => 'Content', 'class' => 'form-control editor-minimal-image', 'data-url' => route('admin.page.image.media', $page->identifier)]) !!}

        </div>

        <div class="clear">

            <div class="form-group float-right">
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, false, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </div>

            <div class="form-group">
                {!! Form::hidden('registered', 0) !!}

                {!! Form::checkbox('registered', 1, false, ['class' => 'featured toggle-switch', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '120', 'data-height' => '20', 'data-on' => 'Registered', 'data-off' => 'Registered']) !!}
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