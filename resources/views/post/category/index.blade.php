@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

@if($products->count())

    <div class="category-container">

        {!! link_to_route('home', 'Home', [], ['title' => 'Home']) !!}

        @foreach($categories as $category)

            {!! link_to_route('product.category.show', $category->name, [$category->path], ['title' => $category->name]) !!}

        @endforeach

    </div>

    <div class="post-listing-container">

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

                                <ul class="list-unstyled">

                                    <li>{!! link_to_route('admin.product.edit', 'Edit', [$product->id], ['title' => 'Click to edit product', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

                                    <li>{!! link_to_route('admin.product.destroy', 'Delete', [$product->id], ['class' => 'delete', 'title' => 'Delete product', 'data-type' => 'product']) !!}</li>

                                </ul>

                                <div class="form-text text-muted">Last Saved: {{ $product->updated_at->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @endforeach

    </div>

@endif

@endsection
