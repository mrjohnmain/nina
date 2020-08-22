@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container product-show-container">

    <div class="row">

        <div class="col-md-12">

            @include('nina::common.embed.category', ['type' => 'product'])

        </div>

    </div>

    <div class="row">

        <div class="col-sm-12">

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

                                        {!! Html::image($image->preview_url, $image->clean_filename, ['class' => '']) !!}

                                    </div>

                                @endif

                            </div>

                        </div>


                        <div class="col-md-3 col-sm-12 sidebar">

                            @if($product->activeAttributes()->count())

                                @include('nina::common.embed.product.attribute', ['attributes' => $product->activeAttributes])

                            @endif

                            @if($product->activeOptions()->count())

                                @include('nina::common.embed.product.option.display', ['options' => $product->activeOptions])

                            @endif

                            @include('nina::common.embed.file', ['parent' => $product])

                            @if($product->staticImages()->count() > 1)

                                @include('nina::common.embed.image.zoom', ['parent' => $product])
                            
                            @endif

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


    </div>

</div>

@endsection
