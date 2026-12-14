@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container collateral-show-container product-show-container">

    @include('nina::common.embed.category.navigation', ['type' => 'product', 'show_home' => true])

    @include('nina::common.embed.filters-note', ['record' => $product])

    <div class="card">

        <div class="card-header">

            <h1>{{ $product->name }}</h1>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-9 col-sm-12 main-section">

                    <div class="main-image-container">

                        @if($image = $product->images()->first())

                            <div class="zoom" data-url="{{ $image->full_url }}">

                                {!! Html::image(route('product.image.width', [$product->id, $image->id, 600]), $image->clean_filename, ['class' => '']) !!}

                            </div>

                            <p>

                                {!! link_to_route('product.image.full', 'View Full Image', [$product->id, $image->id], ['class' => 'full-image', 'target' => '_BLANK']) !!}

                            </p>

                        @endif

                    </div>

                </div>

                <div class="col-md-3 col-sm-12 sub-section">

                    @include('nina::common.embed.product.buy')

                    @include('nina::common.embed.product.attribute')

                    @include('nina::common.embed.product.option.display')

                    @include('nina::common.embed.product.related.thumbnail')

                    @include('nina::common.embed.image.zoom', ['parent' => $product])

                    @include('nina::common.embed.file', ['parent' => $product])

                    @include('nina::common.embed.purchase-url', ['parent' => $product])

                </div>

            </div>

            <div class="row">

                <div class="col-md-12 content-container">

                    {!! $product->content_parsed !!}

                </div>

            </div>

        </div>

    </div>

    @if(config('nina.display.product.show.date') || config('nina.display.product.show.category'))

        <div class="row">

            @if(config('nina.display.product.show.date'))

                <div class="col-md-6 col-sm-12 product-container-publish-date">

                    <h4>Dates</h4>

                    @include('nina::common.embed.publish-date.all', ['type' => 'product'])

                </div>

            @endif

            @if(config('nina.display.product.show.category'))

                <div class="col-md-6 col-sm-12 product-container-category">

                    <h4>Categories</h4>

                    @include('nina::common.embed.category.all', ['categories' => Category::product(), 'type' => 'product'])

                </div>

            @endif

        </div>

    @endif

</div>

@endsection
