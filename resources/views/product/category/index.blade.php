@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

@if($products->count())

    <div class="category-navigation">

        {!! link_to_route('home', 'Home', [], ['title' => 'Home']) !!}

        @foreach($categories as $category)

            | {!! link_to_route('product.category.show', $category->name, [$category->path], ['title' => $category->name]) !!}

        @endforeach

    </div>

    <div class="product-container">

        @foreach($products as $index => $product)

            <div class="card record-container">
                <div class="card-header" id="product-heading-{{ $product->id }}">
                    <h4 class="mb-0 clickable">
                        <a data-toggle="collapse" data-target="#product-{{ $product->id }}" aria-expanded="true" aria-controls="product-{{ $product->id }}">
                            {{ $product->name }}
                        </a>
                    </h4>
                </div>

                <div id="product-{{ $product->id }}" class="collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="product-heading-{{ $product->id }}" data-parent="#accordion-product">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-sm-6">

                                {!! Html::image(route('product.thumbnail', $product->id), $product->name . ' Thumbnail', ['class' => 'product-thumbnail']) !!}

                            </div>

                            <div class="col-sm-6">
                        
                                {!! $product->content_parsed !!}

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @endforeach

    </div>

@endif

@endsection
