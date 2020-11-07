@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

    <div class="product-listing-container">

        @if($base_category ?? false)

            <h1>{{ $base_category->name }}</h1>

        @endif

        @include('nina::common.embed.category.navigation', ['type' => 'product', 'show_home' => true])

        @include('nina::common.embed.products')

        @if(config('nina.display.product.listing.date') || config('nina.display.product.listing.category') || $products->hasMorePages())

            <div class="row">

                @if(config('nina.display.product.listing.date'))

                    <div class="col-md-4 col-sm-12 product-container-publish-date">

                        <h4>Dates</h4>

                        @include('nina::common.embed.publish-date.all', ['type' => 'product'])

                    </div>

                @endif

                @if(config('nina.display.product.listing.category'))

                    <div class="col-md-4 col-sm-12 product-container-category">

                        <h4>Categories</h4>

                        @include('nina::common.embed.category.all', ['categories' => Category::product(), 'type' => 'product'])

                    </div>

                @endif

                @if($products->hasMorePages())

                    <div class="col-md-4 col-sm-12 product-container-navigation">

                        {!! $products->links() !!}

                    </div>

                @endif

            </div>

        @endif

    </div>

@endsection
