{!! Form::open(['route' => $faq->exists ? ['admin.faq.update', $faq->id] : ['admin.faq.store'], 'method' => ($faq->exists ? 'put' : 'post'), 'class' => 'faq-update ajax-form']) !!}

    {!! Form::hidden('id', $faq->id) !!}
    {!! Form::hidden('identifier', $faq->identifier, ['class' => 'identifier']) !!}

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

        <div class="form-group">

            <label>Title</label>

            {!! Form::text('name', $faq->name, ['placeholder' => 'Title', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Content</label>

            {!! Form::textarea('content', $faq->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal-image', 'data-url' => route('admin.faq.image.media', $faq->identifier)]) !!}

        </div>

        @if(config('nina.media-for-images'))

            @include('nina::admin.media.embed.applied', ['record' => $faq])
    
        @else

            <div class="dropzone">
                <div class="file-input file-input-image" data-url="{{ route('admin.faq.image.store', $faq->identifier) }}" data-type="faq" data-id="{{ $faq->identifier }}" data-existing="{{ $faq->exists ? route('admin.faq.image.index', $faq->id) : '' }}"></div>
            </div>

        @endif

        @include('nina::common.parameter', ['record' => $faq])

        <div class="form-group mt-2 right">
            <div class="form-check form-switch">
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $faq->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
            </div>
        </div>

        @if($faq->exists)

            <div class="form-text text-muted text-end">
                Last updated on {{ $faq->updated_at_date_formatted }}
            </div>

        @endif

    </div>
    <div class="modal-footer">

        <div class="text-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($faq->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}