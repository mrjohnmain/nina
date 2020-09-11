{!! Form::open(['route' => ['admin.post.store'], 'method' => 'post', 'class' => 'post-update reference-source-container ajax-form', 'data-load' => '.post-list']) !!}

    {!! Form::hidden('identifier', $post->identifier) !!}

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

            {!! Form::text('name', '', ['placeholder' => 'Name', 'class' => 'form-control reference-source', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            {!! Form::text('reference', '', ['placeholder' => 'Reference', 'class' => 'form-control reference-generate', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <div class="input-group date datepicker">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                </div>
                {!! Form::text('published_at', date('d/m/Y'), ['placeholder' => 'Publish Date', 'class' => 'form-control reference-source', 'required' => 'required']) !!}
            </div>

        </div>

        <div class="form-group">

            {!! Form::textarea('abstract', '', ['placeholder' => 'Abstract', 'class' => 'form-control abstract', 'rows' => 1, 'cols' => null]) !!}

        </div>

        <div class="form-group">

            {!! Form::textarea('content', '', ['placeholder' => 'Content', 'class' => 'form-control editor-minimal-image', 'data-url' => route('admin.post.image.media', $post->identifier)]) !!}

        </div>

        <div class="form-group category-container">

            <div class="category-list">

                @include('nina::admin.category.select', ['category' => null, 'type' => 'post'])

            </div>

            <div class="text-right margin-bottom">

                <button class="btn btn-secondary btn-sm category-add" data-url="{{ route('admin.category.select', 'post') }}">Add New Category</button>

            </div>

        </div>

        <div class="form-group tag-container">

            <div class="tag-list">

                @include('nina::admin.tag.edit', ['tag' => null])

            </div>

            <div class="text-right margin-bottom">

                <button class="btn btn-secondary btn-sm tag-add" data-url="{{ route('admin.tag.edit') }}">Add New Tag</button>

            </div>

        </div>

        <div class="clear">

            <div class="form-group float-right">
                {!! Form::hidden('active', 0) !!}
                {!! Form::checkbox('active', 1, false, ['title' => 'Active', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Active', 'autocomplete' => 'off']) !!}
            </div>

            <div class="form-group">
                {!! Form::hidden('registered', 0) !!}

                {!! Form::checkbox('registered', 1, false, ['class' => 'featured toggle-switch', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '120', 'data-height' => '20', 'data-on' => 'Registered', 'data-off' => 'Registered']) !!}
            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="text-right margin-top">

            <button class="btn btn-md btn-secondary" data-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit('Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}