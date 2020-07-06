@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card">
                <div class="card-header">{{ $article->name }}</div>

                <div class="card-body">

                    @include('nina::common.embed.category', ['type' => 'article'])

                    {!! $article->content_parsed !!}

                </div>
            </div>

        </div>
    </div>
    <div class="row">
        <div class="col-md-12">

            @include('nina::common.embed.image', ['parent' => $article])

        </div>
    </div>
    <div class="row">
        <div class="col-md-12">

            @include('nina::common.embed.file', ['parent' => $article])

        </div>
    </div>
</div>

@endsection
