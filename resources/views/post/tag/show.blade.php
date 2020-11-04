@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

    <div class="post-listing-container tag-listing-container">

        <h1>{{ $filter }}</h1>

        @foreach($posts as $index => $post)

            <div class="card record-container">
                <div class="card-header">

                    <h2>{!! link_to_route('post.category.index', $post->name, [$post->path], ['title' => $post->name]) !!}</h2>

                    @include('nina::common.embed.category.inline', ['parent' => $post])

                </div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-sm-2 sub-section">

                            <h3 class="publish-date">{{ $post->published_at->format(config('nina.date-format.post')) }}</h3>
                            <h4 class="author">{{ $post->user->alias }}</h4>

                        </div>

                        <div class="col-sm-10 main-section">

                            <div class="content-container abstract-container">

                                {!! $post->abstract_parsed !!}

                            </div>

                            @include('nina::common.embed.tag.inline', ['parent' => $post])

                        </div>
                    </div>
                </div>
            </div>

        @endforeach

        <div class="row">

            <div class="col-md-4 col-sm-12 post-container-publish-date">

                <h4>Dates</h4>

                @include('nina::common.embed.publish-date.all', ['type' => 'post'])

            </div>

            <div class="col-md-4 col-sm-12 post-container-category">

                <h4>Categories</h4>

                @include('nina::common.embed.category.all', ['categories' => Category::post(), 'type' => 'post'])

            </div>

            <div class="col-md-4 col-sm-12 post-container-navigation">

                {!! $posts->links() !!}

            </div>

        </div>

    </div>

@endsection
