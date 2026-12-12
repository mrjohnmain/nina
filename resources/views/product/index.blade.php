@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

    <div class="container collateral-listing-container product-listing-container">

        @if($base_category ?? false)

            <div class="collateral-listing-header product-listing-header">

                <h1>{{ $base_category->name }}</h1>

                @include('nina::common.embed.category.navigation', ['type' => 'product', 'show_home' => true])

            </div>

        @endif

        @include('nina::common.embed.products')

        @if(config('nina.display.product.listing.date') || config('nina.display.product.listing.category') || $products->hasPages())

            <div class="row collateral-listing-metadata product-listing-metadata">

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

                @if($products->hasPages())

                    <div class="col-md-4 col-sm-12 product-container-navigation">

                        {!! $products->links() !!}

                    </div>

                @endif

            </div>

        @endif

    </div>

@endsection
