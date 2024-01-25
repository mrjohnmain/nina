{!! Form::open(['route' => ['admin.' . $record->type . '.media.store', [$record->identifier]], 'method' => 'post', 'class' => 'media-embed ajax-form']) !!}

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
                    <a class="nav-link active" data-bs-target="#media-select" id="media-select-tab" data-bs-toggle="tab" aria-controls="media-select" aria-selected="true">Select</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#media-upload" id="media-upload-tab" data-bs-toggle="tab" aria-controls="media-upload">Upload</a>
                </li>

            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active" id="media-select" role="tabpanel" aria-labelledby="media-select-tab">

                    <div class="media-list">

                        @include('nina::admin.media.embed.list')

                    </div>

                </div>

                <div class="tab-pane fade" id="media-upload" role="tabpanel" aria-labelledby="media-upload-tab">


                    <div class="form-group">

                        <div class="dropzone">
                            <div class="file-input file-input-image" data-url="{{ route('admin.media.image.store', $record->identifier) }}" data-id="{{ $record->identifier }}" data-type="media" data-single="false"></div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="modal-footer">

        <div class="text-end mt-3">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Embed', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}