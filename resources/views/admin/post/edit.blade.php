{!! Form::open(['route' => ['admin.post.update', $post->id], 'method' => 'put', 'class' => 'post-update ajax-form', 'data-load' => '.post-list']) !!}

    {!! Form::hidden('id', $post->id) !!}

    <div class="modal-header">
        <h4 class="modal-title" id="generic-label">{{ $title }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">

        <div class="form-group">

            {!! Form::text('name', $post->name, ['placeholder' => 'Name', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('reference', $post->reference, ['placeholder' => 'Reference', 'class' => 'form-control', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <div class="input-group date datepicker">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                </div>
                {!! Form::text('published_at', $post->published_at ? $post->published_at->format('d/m/Y') : '', ['placeholder' => 'Publish Date', 'class' => 'form-control', 'required' => 'required']) !!}
            </div>

        </div>

        <div class="form-group">

            {!! Form::textarea('content', $post->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal', 'rows' => 1, 'cols' => null]) !!}

        </div>

        <div class="form-group text-right">
            <label>
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, $post->active, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </label>
        </div>

        <div class="form-text text-muted text-right">
            Last updated on {{ $post->updated_at->format('d/m/Y') }}
        </div>
    </div>
    <div class="modal-footer">

        <div class="post-right">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Update', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}