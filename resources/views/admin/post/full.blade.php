@extends('nina::layouts.admin')

@section('sidebar-actions')

    @if($post->exists)

        <div class="mt-2 form-text text-muted text-end">
            Last updated on {{ $post->updated_at_date_formatted }}
        </div>

    @endif

    <div class="form-group text-end">

        {!! link_to_route('admin.post.index', 'Cancel', [], ['class' => 'btn btn-md btn-secondary', 'title' => 'Cancel your edit']) !!}

        {!! Form::submit($post->exists ? 'Update' : 'Create', ['class' => 'btn btn-md btn-primary']) !!}

    </div>

    <hr />

    <div class="form-group">

        <label>Publish Date</label>

        <div class="input-group date datepicker">
            <div class="input-group-prepend">
                <span class="input-group-text"><i class="fa fa-calendar"></i></span>
            </div>
            {!! Form::text('published_at', $post->published_at ? $post->published_at->format('d/m/Y') : now()->format('d/m/Y'), ['placeholder' => 'Publish Date', 'class' => 'form-control ' . ($post->exists ? '' : 'reference-source'), 'required' => 'required']) !!}
        </div>

    </div>

    <hr />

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

    <hr />

    <div class="form-group text-center">
        {!! Form::hidden('active', 0) !!}
        <div class="form-check form-switch">
            {!! Form::checkbox('active', 1, $post->active, ['class' => 'form-check-input', 'title' => 'Active', 'autocomplete' => 'off', 'role' => 'switch', 'aria-label' => 'Active']) !!}
            <label class="form-check-label ms-2">Active</label>
        </div>
    </div>

    <div class="form-group text-center">
        {!! Form::hidden('registered', 0) !!}

        <div class="form-check form-switch">
            {!! Form::checkbox('registered', 1, $post->registered, ['class' => 'form-check-input featured toggle-switch', 'role' => 'switch', 'aria-label' => 'Registered']) !!}
            <label class="form-check-label ms-2">Registered</label>
        </div>
    </div>

@endsection

@section('prefix')

    {!! Form::open(['route' => $post->exists ? ['admin.post.update', $post->id] : ['admin.post.store'], 'method' => ($post->exists ? 'put' : 'post'), 'class' => 'post-update full-screen-edit', 'data-load' => '.post-list']) !!}

        {!! Form::hidden('id', $post->id, ['class' => 'id']) !!}
        {!! Form::hidden('identifier', $post->identifier, ['class' => 'identifier']) !!}

@endsection

@section('postfix')

    {!! Form::close() !!}

@endsection

@section('content')

    <div class="card full-edit-container">

        <div class="card-header">

            @if($post->exists)

                <div class="float-end">

                    {!! link_to_route('post.category.index', 'View', [$post->path, 'preview' => true], ['class' => 'btn btn-md btn-secondary', 'target' => '_BLANK', 'title' => 'View This Post']) !!}

                </div>

            @endif

            {{ $title }}

        </div>

        <div class="card-body">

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

                    </div>

                    <div class="tab-pane fade" id="post-content" role="tabpanel" aria-labelledby="post-content-tab">

                        <div class="form-group">

                            <label>Abstract</label>

                            {!! Form::textarea('abstract', $post->abstract, ['placeholder' => 'Abstract', 'class' => 'form-control abstract', 'rows' => 1, 'cols' => null]) !!}

                        </div>

                        <div class="form-group">

                            <label>Content</label>

                            {!! Form::textarea('content', $post->content, ['placeholder' => 'Content', 'class' => 'form-control editor-image', 'data-url' => route('admin.post.image.media', $post->identifier)]) !!}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection