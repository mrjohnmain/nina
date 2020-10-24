@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

    <div class="product-listing-container">

        @if($base_category ?? false)

            <h1>{{ $base_category->name }}</h1>

        @endif

        @include('nina::common.embed.category.navigation', ['type' => 'product', 'show_home' => true])

        @include('nina::common.embed.products')

        {!! $products->links() !!}

    </div>

@endsection
