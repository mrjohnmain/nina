@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

    <div class="product-listing-container">

        @if($base_category ?? false)

            <h1>{{ $base_category->name }}</h1>

        @endif

        @include('nina::common.embed.category.navigation', ['type' => 'product', 'show_home' => true])

        @include('nina::common.embed.products')

        <div class="row">

            <div class="col-md-4 col-sm-12 product-container-publish-date">

                <h4>Dates</h4>

                @include('nina::common.embed.publish-date.all', ['type' => 'product'])

            </div>

            <div class="col-md-4 col-sm-12 product-container-category">

                <h4>Categories</h4>

                @include('nina::common.embed.category.all', ['categories' => Category::product(), 'type' => 'product'])

            </div>

            <div class="col-md-4 col-sm-12 product-container-navigation">

                {!! $products->links() !!}

            </div>

        </div>

    </div>

@endsection
