{!! Form::open(['route' => $post->exists ? ['admin.post.update', $post->id] : ['admin.post.store'], 'method' => ($post->exists ? 'put' : 'post'), 'class' => 'post-update ajax-form', 'data-load' => '.post-list']) !!}

    {!! Form::hidden('id', $post->id, ['class' => 'id']) !!}
    {!! Form::hidden('identifier', $post->identifier, ['class' => 'identifier']) !!}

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

        <div class="tab-classic" role="tabpanel">

            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-target="#post-details" id="post-detail-tab" data-bs-toggle="tab" aria-controls="post-details" aria-selected="true">Details</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#post-content" id="post-content-tab" data-bs-toggle="tab" aria-controls="post-content" aria-selected="true">Content</a>
                </li>

            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active reference-source-container" id="post-details" role="tabpanel" aria-labelledby="post-detail-tab">

                    <div class="form-group">

                        <label>Title</label>

                        {!! Form::text('name', $post->name, ['placeholder' => 'Title', 'class' => 'form-control ' . ($post->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        <label>Subtitle</label>

                        {!! Form::text('subtitle', $post->subtitle, ['placeholder' => 'Subtitle', 'class' => 'form-control']) !!}

                    </div>

                    <div class="form-group">

                        <label>Reference</label>

                        {!! Form::text('reference', $post->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($post->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

                    </div>

                    <div class="form-group">

                        <label>Publish Date</label>

                        <div class="input-group date datepicker">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                            </div>
                            {!! Form::text('published_at', $post->published_at ? $post->published_at->format('d/m/Y') : now()->format('d/m/Y'), ['placeholder' => 'Publish Date', 'class' => 'form-control ' . ($post->exists ? '' : 'reference-source'), 'required' => 'required']) !!}
                        </div>

                    </div>

                    <div class="form-group category-container">

                        <label>Categories</label>

                        <div class="category-list">

                            @if($post->categories()->count())

                                @foreach($post->categories as $category)

                                    @include('nina::admin.category.select', ['category' => $category, 'type' => 'post'])

                                @endforeach

                            @else

                                @include('nina::admin.category.select', ['category' => null, 'type' => 'post'])

                            @endif

                        </div>

                        <div class="text-end mb-3">

                            <button class="btn btn-secondary btn-sm category-add" type="button" data-url="{{ route('admin.category.select', 'post') }}">Add New Category</button>

                        </div>

                    </div>

                    @if(config('nina.media-for-images'))

                        @include('nina::admin.media.embed.applied', ['record' => $post])

                    @else

                        <div class="form-group">

                            <div class="dropzone">
                                <div class="file-input file-input-image" data-url="{{ route('admin.post.image.store', $post->identifier) }}" data-type="post" data-id="{{ $post->identifier }}" data-existing="{{ $post->exists ? route('admin.post.image.index', $post->id) : '' }}"></div>
                            </div>

                        </div>

                    @endif

                    <div class="form-group tag-container">

                        <label>Tags</label>

                        <div class="tag-list">

                            @if($post->tags()->count())

                                @foreach($post->tags as $tag)

                                    @include('nina::admin.tag.edit', ['tag' => $tag])

                                @endforeach

                            @else

                                @include('nina::admin.tag.edit', ['tag' => null])

                            @endif

                        </div>

                        <div class="text-end mb-3">

                            <button class="btn btn-secondary btn-sm tag-add" type="button" data-url="{{ route('admin.tag.edit') }}">Add New Tag</button>

                        </div>

                    </div>

                    @include('nina::common.parameter', ['record' => $post])

                    <div class="clear">

                        <div class="form-group float-end">
                            <div class="form-check form-switch">
                                {!! Form::hidden('active', 0) !!}
                                {!! Form::checkbox('active', 1, $post->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
                                <label class="form-check-label ms-2">Active</label>
                            </div>
                        </div>

                        <div class="form-group">
                            {!! Form::hidden('registered', 0) !!}

                            <div class="form-check form-switch">
                                {!! Form::checkbox('registered', 1, $post->registered, ['class' => 'form-check-input featured toggle-switch', 'role' => 'switch', 'aria-label' => 'Registered']) !!}
                                <label class="form-check-label ms-2">Registered</label>
                            </div>
                        </div>

                    </div>

                    @if($post->exists)

                        <div class="form-text text-muted text-end">
                            Last updated on {{ $post->updated_at_date_formatted }}
                        </div>

                    @endif

                </div>

                <div class="tab-pane fade" id="post-content" role="tabpanel" aria-labelledby="post-content-tab">

                    <div class="form-group">

                        <label>Abstract</label>

                        {!! Form::textarea('abstract', $post->abstract, ['placeholder' => 'Abstract', 'class' => 'form-control abstract', 'rows' => 1, 'cols' => null]) !!}

                    </div>

                    <div class="form-group">

                        <label>Content</label>

                        {!! Form::textarea('content', $post->content, ['placeholder' => 'Content', 'class' => 'form-control editor-minimal-image', 'data-url' => route('admin.post.image.media', $post->identifier)]) !!}

                    </div>

                </div>

            </div>

        </div>

    </div>
    <div class="modal-footer">

        <div class="post-end">

            <button type="button" class="btn btn-md btn-secondary" data-bs-dismiss="modal" aria-label="Close">Close</button>

            {!! Form::submit($post->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}