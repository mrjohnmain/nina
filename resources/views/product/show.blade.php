@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container product-show-container">

    @include('nina::common.embed.category.navigation', ['type' => 'product', 'show_home' => true])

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

                    @if($product->activeAttributes()->count())

                        @include('nina::common.embed.product.attribute', ['attributes' => $product->activeAttributes])

                    @endif

                    @if($product->activeOptions()->count())

                        @include('nina::common.embed.product.option.display', ['options' => $product->activeOptions])

                    @endif

                    @include('nina::common.embed.image.zoom', ['parent' => $product])

                    @include('nina::common.embed.file', ['parent' => $product])

                </div>

            </div>

            <div class="row">

                <div class="col-md-12 content-container">

                    {!! $product->content_parsed !!}

                </div>

            </div>

        </div>

    </div>

</div>



@endsection
