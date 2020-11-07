@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

    <div class="article-listing-container">

        @if($base_category ?? false)

            <h1>{{ $base_category->name }}</h1>

        @endif

        @include('nina::common.embed.category.navigation', ['type' => 'article', 'show_home' => true])

        @include('nina::common.embed.articles')

        @if(config('nina.display.article.listing.date') || config('nina.display.article.listing.category') || $articles->hasMorePages())

            <div class="row">

                @if(config('nina.display.article.listing.date'))

                    <div class="col-md-4 col-sm-12 article-container-publish-date">

                        <h4>Dates</h4>

                        @include('nina::common.embed.publish-date.all', ['type' => 'article'])

                    </div>

                @endif

                @if(config('nina.display.article.listing.date'))

                    <div class="col-md-4 col-sm-12 article-container-category">

                        <h4>Categories</h4>

                        @include('nina::common.embed.category.all', ['categories' => Category::article(), 'type' => 'article'])

                    </div>

                @endif

                @if($articles->hasMorePages())

                    <div class="col-md-4 col-sm-12 article-container-navigation">

                        {!! $articles->links() !!}

                    </div>

                @endif

            </div>

        @endif

    </div>

@endsection
