@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-12">

            @include('nina::common.embed.category.navigation', ['type' => 'article'])

            @include('nina::common.embed.articles')

            {!! $articles->links() !!}

        </div>

    </div>

</div>

@endsection
