{!! Form::open(['route' => $information->exists ? ['admin.information.update', $information->id] : ['admin.information.store'], 'method' => ($information->exists ? 'put' : 'post'), 'class' => 'information-update ajax-form']) !!}

    {!! Form::hidden('id', $information->id) !!}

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

            {!! Form::text('name', $information->name, ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'form-control ' . ($information->exists ? '' : 'reference-source')]) !!}

        </div>

        <div class="form-group">

            <label>Reference</label>

            {!! Form::text('reference', $information->reference, ['placeholder' => 'Reference', 'class' => 'form-control', 'required' => 'form-control ' . ($information->exists ? '' : 'reference-generate')]) !!}

        </div>

        <div class="form-group mb-2">

            <label>Content</label>

            {!! Form::textarea('content', $information->content, ['placeholder' => 'Content', 'class' => 'form-control', 'rows' => 1, 'cols' => null]) !!}

        </div>

        <div class="form-group text-end">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $information->active, ['title' => 'Active', 'data-bs-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </label>
        </div>

        @if($information->exists)

            <div class="form-text text-muted text-end">
                Last updated on {{ $information->updated_at_date_formatted }}
            </div>

        @endif

    </div>
    <div class="modal-footer">

        <div class="text-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($information->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}