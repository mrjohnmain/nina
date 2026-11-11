@extends('nina::layouts.admin')

@section('sidebar-actions')

    <div class="form-group">

        <label>Publish Date</label>

        <div class="input-group date datepicker">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-calendar"></i></span>
            </div>
            {!! Form::text('published_at', $article->published_at ? $article->published_at->format('d/m/Y') : now()->format('d/m/Y'), ['placeholder' => 'Publish Date', 'class' => 'form-control ' . ($article->exists ? '' : 'reference-source'), 'required' => 'required']) !!}
        </div>

    </div>

    <hr />

    <div class="form-group text-center">
        {!! Form::hidden('active', 0) !!}
        <div class="form-check form-switch">
{!! Form::checkbox('active', 1, $article->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
<label class="form-check-label ms-2">Active</label>
</div>
    </div>

    <div class="form-group text-center">
        {!! Form::hidden('registered', 0) !!}

        <div class="form-check form-switch">
{!! Form::checkbox('registered', 1, $article->registered, ['class' => 'form-check-input featured toggle-switch', 'role' => 'switch', 'aria-label' => 'Registered']) !!}
<label class="form-check-label ms-2">Registered</label>
</div>
    </div>

    <hr />

    <div class="form-group text-end">

        {!! link_to_route('admin.article.index', 'Cancel', [], ['class' => 'btn btn-md btn-secondary', 'title' => 'Cancel your edit']) !!}

        {!! Form::submit($article->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

    </div>

    @if($article->exists)

        <div class="mt-2 form-text text-muted text-end">
            Last updated on {{ $article->updated_at_date_formatted }}
        </div>

    @endif

@endsection

@section('prefix')

    {!! Form::open(['route' => $article->exists ? ['admin.article.update', $article->id] : ['admin.article.store'], 'method' => ($article->exists ? 'put' : 'post'), 'class' => 'article-update full-screen-edit']) !!}

    {!! Form::hidden('id', $article->id, ['class' => 'id']) !!}
    {!! Form::hidden('identifier', $article->identifier, ['class' => 'identifier']) !!}

@endsection

@section('postfix')

    {!! Form::close() !!}

@endsection

@section('content')

    <div class="card full-edit-container">

        <div class="card-header">

            @if($article->exists)

                <div class="float-end">

                    {!! link_to_route('article.category.index', 'View', [$article->path, 'preview' => true], ['class' => 'btn btn-md btn-secondary', 'target' => '_BLANK', 'title' => 'View This Article']) !!}

                </div>

            @endif

            {{ $title }}

        </div>

        <div class="card-body">

            <div class="tab-classic" role="tabpanel">

                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-target="#article-details" id="article-detail-tab" data-bs-toggle="tab" aria-controls="article-details" aria-selected="true">Details</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-target="#article-content" id="article-content-tab" data-bs-toggle="tab" aria-controls="article-content" aria-selected="true">Content</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-target="#article-images" id="article-image-tab" data-bs-toggle="tab" aria-controls="article-images" aria-selected="true">Images</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-target="#article-files" id="article-file-tab" data-bs-toggle="tab" aria-controls="article-files" aria-selected="true">Files</a>
                    </li>
                </ul>

                <div class="tab-content">

                    <div class="tab-pane fade show active reference-source-container" id="article-details" role="tabpanel" aria-labelledby="article-detail-tab">

                        <div class="form-group">

                            <label>Title</label>

                            {!! Form::text('name', $article->name, ['placeholder' => 'Title', 'class' => 'form-control ' . ($article->exists ? '' : 'reference-source'), 'required' => 'required']) !!}

                        </div>

                        <div class="form-group">

                            <label>Subtitle</label>

                            {!! Form::text('subtitle', $article->subtitle, ['placeholder' => 'Subtitle', 'class' => 'form-control']) !!}

                        </div>

                        <div class="form-group">

                            <label>Reference</label>

                            {!! Form::text('reference', $article->reference, ['placeholder' => 'Reference', 'class' => 'form-control ' . ($article->exists ? '' : 'reference-generate'), 'required' => 'required']) !!}

                        </div>

                        <div class="form-group category-container">

                            <label>Categories</label>

                            <div class="category-list">

                                @if($article->categories()->count())

                                    @foreach($article->categories as $category)

                                        @include('nina::admin.category.select', ['category' => $category, 'type' => 'article'])

                                    @endforeach

                                @else

                                    @include('nina::admin.category.select', ['category' => null, 'type' => 'article'])

                                @endif

                            </div>

                            <div class="text-end mb-3">

                                <button class="btn btn-secondary btn-sm category-add" type="button" data-url="{{ route('admin.category.select', 'article') }}">Add New Category</button>

                            </div>

                        </div>

                        <div class="form-group tag-container">

                            <label>Tags</label>

                            <div class="tag-list">

                                @if($article->tags()->count())

                                    @foreach($article->tags as $tag)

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

                        @include('nina::common.parameter', ['record' => $article])

                        @if(config('nina.media-for-images'))

                            @include('nina::admin.media.embed.applied', ['record' => $article])
                    
                        @else

                            <div class="form-group">

                                <div class="dropzone">
                                    <div class="file-input file-input-image" data-url="{{ route('admin.article.image.store', $article->identifier) }}" data-type="article" data-id="{{ $article->identifier }}" data-existing="{{ $article->exists ? route('admin.article.image.index', $article->id) : '' }}"></div>
                                </div>

                            </div>

                        @endif

                    </div>

                    <div class="tab-pane fade" id="article-content" role="tabpanel" aria-labelledby="article-content-tab">

                        <div class="form-group">

                            <label>Abstract</label>

                            {!! Form::textarea('abstract', $article->abstract, ['placeholder' => 'Abstract', 'class' => 'form-control abstract', 'rows' => 1, 'cols' => null]) !!}

                        </div>

                        <div class="form-group">

                            <label>Content</label>

                            {!! Form::textarea('content', $article->content, ['placeholder' => 'Content', 'class' => 'form-control editor-image', 'data-url' => route('admin.article.image.media', $article->identifier)]) !!}

                        </div>

                    </div>

                    <div class="tab-pane fade" id="article-images" role="tabpanel" aria-labelledby="article-image-tab">

                        <div class="dropzone">
                            <div class="file-input file-input-image" data-url="{{ route('admin.article.image.store', $article->identifier) }}" data-type="article" data-id="{{ $article->identifier }}" data-existing="{{ $article->exists ? route('admin.article.image.index', $article->id) : '' }}"></div>
                        </div>

                    </div>

                    <div class="tab-pane fade" id="article-files" role="tabpanel" aria-labelledby="article-file-tab">

                        <div class="dropzone">
                            <div class="file-input file-input-file" data-url="{{ route('admin.article.file.store', $article->identifier) }}" data-type="article" data-id="{{ $article->identifier }}" data-existing="{{ $article->exists ? route('admin.article.file.index', $article->id) : '' }}"></div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
