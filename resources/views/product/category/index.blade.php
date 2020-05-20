@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            @foreach($products as $product)

                <div class="card">
                    <div class="card-header">{{ $product->name }}</div>

                    <div class="card-body">

                        {!! $product->content_parsed !!}

                    </div>
                </div>

            @endforeach

        </div>
    </div>
</div>

@endsection
