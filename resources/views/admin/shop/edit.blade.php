{!! Form::open(['route' => $shop->exists ? ['admin.shop.update', $shop->id] : ['admin.shop.store'], 'method' => ($shop->exists ? 'put' : 'post'), 'class' => 'shop-update ajax-form']) !!}

    {!! Form::hidden('id', $shop->id, ['class' => 'id']) !!}
    {!! Form::hidden('identifier', $shop->identifier, ['class' => 'identifier']) !!}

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

            <label>Title</label>

            {!! Form::text('name', $shop->name, ['placeholder' => 'Title', 'class' => 'form-control ' . ($shop->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Reference</label>

            {!! Form::text('reference', $shop->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($shop->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

        </div>

        <div class="form-group content-1">

            <label>Description</label>

            {!! Form::textarea('content', $shop->content, ['placeholder' => 'Description', 'class' => 'form-control editor-minimal-image', 'data-url' => route('admin.shop.image.media', $shop->identifier)]) !!}

        </div>

        @include('nina::common.parameter', ['record' => $shop])

        <div class="clear">

            <div class="form-group float-end">
                {!! Form::hidden('active', 0) !!}
                <div class="form-check form-switch">
{!! Form::checkbox('active', 1, $shop->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
</div>
            </div>

        </div>

        @if($shop->exists)

            <div class="form-text text-muted text-end">
                Last updated on {{ $shop->updated_at_date_formatted }}
            </div>

        @endif

    </div>
    <div class="modal-footer">

        <div class="text-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($shop->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}