{!! Form::open(['route' => ['help.comment.store', $help->id], 'method' => 'post', 'files' => true, 'class' => 'help-comment-update']) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">

        <div class="mb-3">

            {!! Form::textarea('content', '', ['placeholder' => 'Comment', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="mb-3">

            {!! Form::label('Supporting File') !!}
            {!! Form::file('file') !!}

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-end mt-3">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}