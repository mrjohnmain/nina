<div class="card record-container">
    <div class="card-header">
        <h2 class="mb-0 clickable">
            {!! link_to_route('post.category.index', $post->name, [$post->path], ['title' => $post->name]) !!}
        </h2>

        @include('nina::common.embed.category.inline', ['parent' => $post])

    </div>
    <div class="card-body">

        <div class="row">
            <div class="col-md-2 col-sm-12 sub-section">

                <h3 class="publish-date">{{ $post->published_at->format(config('nina.date-format.post')) }}</h3>
                <h4 class="author">{{ $post->user->alias }}</h4>

            </div>

            <div class="col-md-10 col-sm-12 main-section">

                <div class="content-container abstract-container">

                    {!! $post->abstract_parsed !!}

                </div>

                <div class="image-container">

                    @include('nina::common.embed.media', ['media' => $post->media()->first()])

                </div>

                @include('nina::common.embed.tag.inline', ['parent' => $post])

            </div>
        </div>
    </div>
</div>