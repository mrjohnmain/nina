@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

{? $basket_text = trim(Text::embed('basket-index', false)) ?}

@if($basket_text !== '')
    @section('sidebar-content')
        {!! $basket_text !!}
    @endsection
@endif

@section('content')

<div class="container basket-container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-0">{{ $title }}</h1>
                    @include('nina::common.embed.currency', ['id' => 'basket-currency'])
                </div>

                <div class="card-body">

                    @if($basket && $basket->items->isNotEmpty())

                        <ul class="list-unstyled mb-0 basket-items">

                            @foreach($basket->items as $item)

                                @include('nina::basket.item')

                            @endforeach

                        </ul>

                        @include('nina::basket.voucher')

                        @include('nina::checkout.totals')

                        <div class="d-flex justify-content-between mt-3">

                            {!! Form::open(['route' => 'basket.destroy', 'method' => 'DELETE']) !!}
                                <button type="submit" class="btn btn-link">Empty basket</button>
                            {!! Form::close() !!}

                            <a href="{{ route('checkout.index') }}" class="btn btn-primary">Checkout</a>

                        </div>

                    @else

                        <p>Your basket is empty.</p>

                        @if(Route::has('product.index'))
                            <a href="{{ route('product.index') }}" class="btn btn-primary">{{ config('nina.sections.product', 'Products') }}</a>
                        @endif

                    @endif

                </div>

            </div>
        </div>

        @if($basket_text !== '')

            <div class="col-md-4">

                @include('nina::common.sidebar')

            </div>

        @endif
    </div>
</div>

@endsection
