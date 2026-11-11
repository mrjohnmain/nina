{!! Form::open(['route' => $text->exists ? ['admin.text.update', $text->id] : ['admin.text.store'], 'method' => ($text->exists ? 'put' : 'post'), 'class' => 'text-update ajax-form']) !!}

    {!! Form::hidden('id', $text->id) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body reference-source-container">

        <div class="form-group">

            <label>Name</label>

            {!! Form::text('name', $text->name, ['placeholder' => 'Name', 'class' => 'form-control ' . ($text->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Reference</label>

            {!! Form::text('reference', $text->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($text->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

        </div>

        <div class="form-group mb-2">

            <label>Content</label>

            {!! Form::textarea('content', $text->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal', 'rows' => 1, 'cols' => null]) !!}

        </div>

        <div class="form-group text-end">
            <div class="form-check form-switch">
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $text->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
            </div>
        </div>

        @if($text->exists)

            <div class="form-text text-muted text-end">
                Last updated on {{ $text->updated_at_date_formatted }}
            </div>

        @endif

    </div>
    <div class="modal-footer">

        <div class="text-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($text->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}