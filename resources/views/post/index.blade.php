@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

    <div class="post-listing-container">

        @if($base_category ?? false)

            <h1>{{ $base_category->name }}</h1>

        @endif

        @include('nina::common.embed.category.navigation', ['type' => 'post', 'show_home' => false])

        @include('nina::common.embed.posts', ['categories' => Category::post()])

        @if(config('nina.display.post.listing.date') || config('nina.display.post.listing.category') || $posts->hasMorePages())

            <div class="row">

                @if(config('nina.display.post.listing.date'))

                    <div class="col-md-4 col-sm-12 post-container-publish-date">

                        <h4>Dates</h4>

                        @include('nina::common.embed.publish-date.all', ['type' => 'post'])

                    </div>

                @endif

                @if(config('nina.display.post.listing.category'))

                    <div class="col-md-4 col-sm-12 post-container-category">

                        <h4>Categories</h4>

                        @include('nina::common.embed.category.all', ['categories' => Category::post(), 'type' => 'post'])

                    </div>

                @endif

                @if($posts->hasMorePages())

                    <div class="col-md-4 col-sm-12 post-container-navigation">

                        {!! $posts->links() !!}

                    </div>

                @endif

            </div>

        @endif

    </div>

@endsection
