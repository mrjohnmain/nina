{!! Form::open(['route' => ['admin.post.store'], 'method' => 'post', 'class' => 'post-update ajax-form-admin', 'data-load' => '.post-quick']) !!}

    {!! Form::hidden('id', $post->id, ['class' => 'id']) !!}
    {!! Form::hidden('quick', true, ['class' => 'quick']) !!}
    {!! Form::hidden('identifier', $post->identifier, ['class' => 'identifier']) !!}

    <div class="reference-source-container">

        <div class="form-group">

            <label>Title</label>

            {!! Form::text('name', '', ['placeholder' => 'Title', 'class' => 'form-control reference-source', 'required' => 'required']) !!}

        </div>

        <div class="form-group">

            <label>Reference</label>

            {!! Form::text('reference', '', ['placeholder' => 'Reference', 'class' => 'form-control reference-generate', 'required' => 'required']) !!}

        </div>

        @if(config('nina.media-for-images'))

            @include('nina::admin.media.embed.applied', ['record' => $post])

        @else

            <div class="form-group">

                <div class="dropzone">
                    <div class="file-input file-input-image" data-url="{{ route('admin.post.image.store', $post->identifier) }}" data-type="post" data-id="{{ $post->identifier }}" data-existing=""></div>
                </div>

            </div>

        @endif

        <div class="form-group">

            <label>Content</label>

            {!! Form::textarea('content', '', ['placeholder' => 'Content', 'class' => 'form-control editor-minimal-image', 'data-url' => route('admin.post.image.media', $post->identifier)]) !!}

        </div>

        <div class="form-group mt-2 right">

            {!! Form::submit('Create', ['class' => 'btn btn-md btn-primary']) !!}

        </div>

    </div>

{!! Form::close() !!}