{!! Form::open(['route' => ['admin.article.store'], 'method' => 'post', 'class' => 'article-update ajax-form', 'data-load' => '.article-list']) !!}

    {!! Form::hidden('identifier', $article->identifier) !!}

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

        <div class="tab-classic" role="tabpanel">

            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" href="#article-details" id="article-detail-tab" data-toggle="tab" aria-controls="article-details" aria-selected="true">Details</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#article-content" id="article-content-tab" data-toggle="tab" aria-controls="article-content" aria-selected="true">Content</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#article-images" id="article-image-tab" data-toggle="tab" aria-controls="article-images" aria-selected="true">Images</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#article-files" id="article-file-tab" data-toggle="tab" aria-controls="article-files" aria-selected="true">Files</a>
                </li>
            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active reference-source-container" id="article-details" role="tabpanel" aria-labelledby="article-detail-tab">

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

                    <div class="form-group category-container clear-container">

                        <div class="category-list">

                            @include('nina::admin.category.select', ['category' => null, 'type' => 'article'])

                        </div>

                        <div class="text-right margin-bottom">

                            <button class="btn btn-secondary btn-sm category-add" data-url="{{ route('admin.category.select', 'article') }}">Add New Category</button>

                        </div>

                    </div>

                    <div class="form-group tag-container clear-container">

                        <div class="tag-list">

                            @include('nina::admin.tag.edit', ['tag' => null])

                        </div>

                        <div class="text-right margin-bottom">

                            <button class="btn btn-secondary btn-sm tag-add" data-url="{{ route('admin.tag.edit') }}">Add New Tag</button>

                        </div>

                    </div>

                    <div class="form-group float-right">
                        {!! Form::hidden('active', 0) !!}

                        {!! Form::checkbox('active', 1, false, ['class' => 'active toggle-switch', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '90', 'data-height' => '20', 'data-on' => 'Active', 'data-off' => 'Inactive']) !!}

                    </div>

                    <div class="form-group">
                        {!! Form::hidden('registered', 0) !!}

                        {!! Form::checkbox('registered', 1, false, ['class' => 'registered toggle-switch', 'data-toggle' => 'toggle', 'data-onstyle' => 'success', 'data-width' => '150', 'data-height' => '20', 'data-on' => 'Registered User', 'data-off' => 'Registered User']) !!}

                    </div>

                </div>

                <div class="tab-pane fade" id="article-content" role="tabpanel" aria-labelledby="article-content-tab">

                    <div class="form-group">

                        {!! Form::textarea('abstract', '', ['placeholder' => 'Abstract', 'class' => 'form-control abstract', 'rows' => 1, 'cols' => null]) !!}

                    </div>

                    <div class="form-group">

                        {!! Form::textarea('content', '', ['placeholder' => 'Content', 'class' => 'form-control editor-image', 'data-url' => route('admin.article.image.media', $article->identifier)]) !!}

                    </div>

                </div>

                <div class="tab-pane fade" id="article-images" role="tabpanel" aria-labelledby="article-image-tab">

                    <div class="dropzone">
                        <div class="file-input file-input-image" data-url="{{ route('admin.article.image.store', $article->identifier) }}" data-type="article" data-id="{{ $article->identifier }}"></div>
                    </div>

                </div>

                <div class="tab-pane fade" id="article-files" role="tabpanel" aria-labelledby="article-file-tab">

                    <div class="dropzone">
                        <div class="file-input file-input-file" data-url="{{ route('admin.article.file.store', $article->identifier) }}" data-type="article" data-id="{{ $article->identifier }}"></div>
                    </div>

                </div>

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