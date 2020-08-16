@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

@if($products->count())

    @include('nina::common.embed.category', ['type' => 'product'])

    <div class="product-listing-container">

        @foreach($products as $index => $product)

            <div class="card record-container">
                <div class="card-header">
                    <h4 class="mb-0 clickable">
                        {!! link_to_route('product.category.show', $product->name, [$product->path], ['title' => $product->name]) !!}
                    </h4>
                </div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-sm-6 thumbnail-container">

                            <a href="{{ route('product.category.show', [$product->path]) }}" title="{{ $product->name }}">
                                {!! Html::image(route('product.thumbnail', $product->id), $product->name . ' Thumbnail', ['class' => 'product-thumbnail']) !!}
                            </a>

                        </div>

                        <div class="col-sm-6">
                    
                            <div class="content-container">

                                {!! $product->content_parsed !!}

                            </div>

                            @if($product->activeAttributes()->count())

                                @include('nina::common.embed.product.attribute', ['attributes' => $product->activeAttributes])

                            @endif

                        </div>
                    </div>
                </div>
            </div>

        @endforeach

    </div>

@endif

@endsection
