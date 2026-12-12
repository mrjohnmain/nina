{!! Form::open(['route' => $gallery->exists ? ['admin.gallery.update', $gallery->id] : ['admin.gallery.store'], 'method' => ($gallery->exists ? 'put' : 'post'), 'class' => 'gallery-update ajax-form']) !!}

    {!! Form::hidden('id', $gallery->id, ['class' => 'id']) !!}
    {!! Form::hidden('identifier', $gallery->identifier, ['class' => 'identifier']) !!}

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
                    <a class="nav-link active" data-bs-target="#gallery-details" id="gallery-detail-tab" data-bs-toggle="tab" aria-controls="gallery-details" aria-selected="true">Details</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#gallery-images" id="gallery-image-tab" data-bs-toggle="tab" aria-controls="gallery-images" aria-selected="true">Images</a>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active reference-source-container" id="gallery-details" role="tabpanel" aria-labelledby="gallery-detail-tab">

                    <div class="form-group">

                        <label>Name</label>

                        {!! Form::text('name', $gallery->name, ['placeholder' => 'Name', 'class' => 'form-control ' . ($gallery->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        <label>Reference</label>

                        {!! Form::text('reference', $gallery->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($gallery->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        <label>Display Type</label>

                        {!! Form::select('display', ['mosaic' => 'Mosaic', 'carousel' => 'Carousel', 'zoom' => 'Zoom'], $gallery->display, ['class' => 'form-control']) !!}

                    </div>

                    <div class="form-group">

                        <label>Content</label>

                        {!! Form::textarea('content', $gallery->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal']) !!}

                    </div>

                    <div class="row mt-2">

                        <div class="form-group col-sm-12 right">
                            {!! Form::hidden('active', 0) !!}

                            <div class="form-check form-switch">
{!! Form::checkbox('active', 1, $gallery->active, ['class' => 'form-check-input active toggle-switch', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
</div>

                        </div>

                    </div>

                    @include('nina::common.parameter', ['record' => $gallery])

                </div>

                <div class="tab-pane fade" id="gallery-images" role="tabpanel" aria-labelledby="gallery-image-tab">

                    @if(config('nina.media-for-images'))

                        @include('nina::admin.media.embed.applied', ['record' => $gallery])
                
                    @else

                        <div class="dropzone">
                            <div class="file-input file-input-image" data-url="{{ route('admin.gallery.image.store', $gallery->identifier) }}" data-type="gallery" data-id="{{ $gallery->identifier }}" data-existing="{{ $gallery->exists ? route('admin.gallery.image.index', $gallery->id) : '' }}"></div>
                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

    <div class="modal-footer">

        <div class="text-end mt-3">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($gallery->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}