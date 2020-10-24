@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

    <div class="post-listing-container">

        @if($base_category ?? false)

            <h1>{{ $base_category->name }}</h1>

        @endif

        @include('nina::common.embed.category.navigation', ['type' => 'post', 'show_home' => false])

        @include('nina::common.embed.posts', ['categories' => Category::post()])

        {!! $posts->links() !!}

        @include('nina::common.embed.category.all', ['categories' => Category::post()])

        @include('nina::common.embed.publish-date.all', ['type' => 'post'])

    </div>

@endsection
