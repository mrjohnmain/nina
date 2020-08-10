@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container product-container">

    <div class="row">

        <div class="col-md-12">

            @include('nina::common.embed.category', ['type' => 'product'])

        </div>

    </div>

    <div class="row justify-content-center">

        <div class="col-md-9">

            <div class="card">
                <div class="card-header">{{ $product->name }}</div>

                <div class="card-body">

                    {!! $product->content_parsed !!}

                </div>
            </div>

        </div>
        <div class="col-md-3">

            <div class="row">
                <div class="col-md-12">

                    @include('nina::common.embed.image.carousel', ['parent' => $product])

                </div>
            </div>

        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            @include('nina::common.embed.file', ['parent' => $product])

        </div>
    </div>

</div>

@endsection
