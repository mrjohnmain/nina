{!! Form::open(['route' => $information->exists ? ['admin.information.update', $information->id] : ['admin.information.store'], 'method' => ($information->exists ? 'put' : 'post'), 'class' => 'information-update ajax-form', 'data-load' => '.information-list']) !!}

    {!! Form::hidden('id', $information->id) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="full-width-toggle" aria-label="Full Width Toggle" title="Toggle Full Width">
            &lt;&gt;
        </button>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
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

        <div class="form-group">

            <label>Content</label>

            {!! Form::text('content', $information->content, ['placeholder' => 'Content', 'class' => 'form-control']) !!}

        </div>

        <div class="form-group text-right">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $information->active, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </label>
        </div>

        @if($information->exists)

            <div class="form-text text-muted text-right">
                Last updated on {{ $information->updated_at->format('d/m/Y') }}
            </div>

        @endif

    </div>
    <div class="modal-footer">

        <div class="text-right">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($information->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}