{!! Form::open(['route' => ['admin.page.update', $page->id], 'method' => 'put', 'class' => 'page-update ajax-form', 'data-load' => '.page-list']) !!}

    {!! Form::hidden('id', $page->id) !!}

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

            {!! Form::text('name', $page->name, ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('reference', $page->reference, ['placeholder' => 'Reference', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::textarea('content', $page->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal-image', 'data-url' => route('admin.page.image.media', $page->identifier)]) !!}

        </div>

        <div class="form-group text-right">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $page->active, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </label>
        </div>

        <div class="form-text text-muted text-right">
            Last updated on {{ $page->updated_at->format('d/m/Y') }}
        </div>
    </div>
    <div class="modal-footer">

        <div class="text-right">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Update', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}