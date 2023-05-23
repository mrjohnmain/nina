@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="collatoral-show-container article-show-container">

    <div class="row">

        <div class="col-md-12">

            @include('nina::common.embed.category.navigation', ['type' => 'article'])

        </div>

    </div>

    <div class="row justify-content-center">

        <div class="col-md-9">

            <div class="card">
                <div class="card-header">

                    <h2>{{ $article->name }}</h2>

                </div>

                <div class="card-body">

                    {!! $article->content_parsed !!}

                </div>
            </div>

        </div>
        <div class="col-md-3">

            <div class="row">
                <div class="col-md-12">

                    @include('nina::common.embed.image.carousel', ['parent' => $article])

                </div>
            </div>

        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            @include('nina::common.embed.file', ['parent' => $article])

        </div>
    </div>

    @if(config('nina.display.article.show.date') || config('nina.display.article.article.category'))

        <div class="row">

            @if(config('nina.display.article.show.date'))

                <div class="col-md-6 col-sm-12 article-container-publish-date">

                    <h4>Dates</h4>

                    @include('nina::common.embed.publish-date.all', ['type' => 'article'])

                </div>

            @endif

            @if(config('nina.display.article.show.category'))

                <div class="col-md-6 col-sm-12 article-container-category">

                    <h4>Categories</h4>

                    @include('nina::common.embed.category.all', ['categories' => Category::article(), 'type' => 'article'])

                </div>

            @endif

        </div>

    @endif

</div>

@endsection
