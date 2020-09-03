@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container article-container">

    <div class="row">

        <div class="col-md-12">

            @include('nina::common.embed.category.navigation', ['type' => 'article'])

        </div>

    </div>

    <div class="row justify-content-center">

        <div class="col-md-9">

            <div class="card">
                <div class="card-header">

                    <h1>{{ $article->name }}</h1>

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

</div>

@endsection
