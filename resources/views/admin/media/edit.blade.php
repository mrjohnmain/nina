{!! Form::open(['route' => $media->exists ? ['admin.media.update', $media->id] : ['admin.media.store'], 'method' => ($media->exists ? 'put' : 'post'), 'class' => 'media-update ajax-form']) !!}

    {!! Form::hidden('id', $media->id, ['class' => 'id']) !!}
    {!! Form::hidden('identifier', $media->identifier, ['class' => 'identifier']) !!}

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

            {!! Form::text('name', $media->name, ['placeholder' => 'Name', 'class' => 'form-control ' . ($media->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Reference</label>

            {!! Form::text('reference', $media->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($media->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Tooltip</label>

            {!! Form::text('content', $media->content, ['placeholder' => 'Tooltip', 'class' => 'form-control']) !!}

        </div>

        <div class="form-group mt-2">

            <div class="dropzone">
                <div class="file-input file-input-image" data-url="{{ route('admin.media.image.store', $media->identifier) }}" data-type="media" data-id="{{ $media->identifier }}" data-single="true" data-existing="{{ $media->exists ? route('admin.media.image.index', $media->id) : '' }}"></div>
            </div>

        </div>

        <div class="row mt-2">

            <div class="form-group col-sm-12 right">
                {!! Form::hidden('active', 0) !!}

                <div class="form-check form-switch">
{!! Form::checkbox('active', 1, $media->active, ['class' => 'form-check-input active toggle-switch', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
</div>

            </div>

        </div>

    </div>

    <div class="modal-footer">

        <div class="text-end mt-3">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($media->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}