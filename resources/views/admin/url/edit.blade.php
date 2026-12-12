{!! Form::open(['route' => $url->exists ? ['admin.url.update', $url->id] : ['admin.url.store'], 'method' => ($url->exists ? 'put' : 'post'), 'class' => 'url-update ajax-form']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            <label>Goes to</label>

            {!! Form::url('url', $url->url, ['placeholder' => 'https://', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Code</label>

            {!! Form::text('code', $url->code, ['placeholder' => 'Leave empty to make one', 'class' => 'form-control']) !!}

            <div class="form-text text-muted">Letters, numbers, dashes and underscores. It does not matter which case people type.</div>

        </div>

        @if($url->exists)

            <div class="form-text text-muted">{{ $url->full_url }}</div>

        @endif

    </div>
    <div class="modal-footer">

        <div class="text-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($url->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}
