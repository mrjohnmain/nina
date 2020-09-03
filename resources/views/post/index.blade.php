@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

    <div class="post-listing-container">

        @if($base_category ?? false)

            <h1>{{ $base_category->name }}</h1>

        @endif

        @include('nina::common.embed.category.navigation', ['type' => 'post'])

        @foreach($posts as $index => $post)

            <div class="card record-container">
                <div class="card-header">
                    <h3 class="mb-0 clickable">
                        {!! link_to_route('post.category.index', $post->name, [$post->path], ['title' => $post->name]) !!}
                    </h3>

                    @include('nina::common.embed.category.inline', ['parent' => $post])

                </div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-sm-2 date-container">

                            <h2>{{ $post->published_at->format('d/m/Y') }}</h2>

                        </div>

                        <div class="col-sm-10">

                            <div class="content-container">

                                {!! $post->abstract_parsed !!}

                            </div>

                            @include('nina::common.embed.tag.inline', ['parent' => $post])

                        </div>
                    </div>
                </div>
            </div>

        @endforeach

    </div>

@endsection
