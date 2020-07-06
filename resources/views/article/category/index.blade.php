@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            @include('nina::common.embed.category', ['type' => 'article'])


            @foreach($articles as $article)

                <div class="card">

                    <div class="card-header">

                        {!! link_to($article->url, $article->name) !!}
                    </div>

                    <div class="card-body">

                        {!! $article->content_parsed !!}

                    </div>

                </div>

            @endforeach

        </div>
    </div>
</div>

@endsection
