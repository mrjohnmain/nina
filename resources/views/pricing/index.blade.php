@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container">
    <h1>{{ $title }}</h1>

    <div class="row">
        @foreach($plans as $key => $plan)
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-header"><h2 class="h4 mb-0">{{ $plan['name'] }}</h2></div>
                    <div class="card-body">
                        <p>{{ $plan['price'] ? '£' . $plan['price'] . ' a month' : 'Free' }}</p>

                        @if(!empty($plan['stripe_price']) && $billing_available)
                            @auth
                                {!! Form::open(['route' => 'billing.checkout', 'method' => 'POST']) !!}
                                    <button type="submit" class="btn btn-primary">Choose {{ $plan['name'] }}</button>
                                {!! Form::close() !!}
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
