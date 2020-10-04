@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-12">

            @include('nina::common.embed.category.navigation', ['type' => 'article'])

            @foreach($articles as $article)

                <div class="article-list-container">

                    <div class="card">

                        <div class="card-header">

                            <div class="float-right small">

                                @include('nina::common.embed.category.navigation', ['type' => 'article', 'categories' => $article->category_hierarchy])

                            </div>

                            {!! link_to($article->category_url, $article->name) !!}

                        </div>

                        <div class="card-body">

                            {!! $article->abstract_parsed !!}

                        </div>

                    </div>

                </div>

            @endforeach

            {!! $articles->links() !!}

        </div>

    </div>

</div>

@endsection
