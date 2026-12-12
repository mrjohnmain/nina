@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

{? $use_billing = (bool) old('use_address_billing', !$user->exists || !$user->addresses()->delivery()->exists()) ?}

<div class="container checkout-container">

    <h1>{{ $title }}</h1>

    {!! Form::open(['route' => 'checkout.store', 'method' => 'POST', 'class' => 'checkout-form']) !!}

        <div class="row">

            <div class="col-md-7">

                @guest
                    <p>Already have an account? <a href="{{ route('login') }}">Log in</a></p>
                @endguest

                @include('nina::checkout.customer')

                <fieldset class="mb-4">

                    <legend>Billing address</legend>

                    @include('nina::checkout.address', ['type' => 'billing', 'address' => $user->address_billing])

                    <div class="form-check">
                        <input type="hidden" name="use_address_billing" value="0">
                        <input type="checkbox" id="use-address-billing" name="use_address_billing" value="1" class="form-check-input use-address-billing" @checked($use_billing)>
                        <label for="use-address-billing" class="form-check-label">Deliver to this address</label>
                    </div>

                </fieldset>

                <fieldset class="mb-4 address-delivery {{ $use_billing ? 'hidden' : '' }}">

                    <legend>Delivery address</legend>

                    @include('nina::checkout.address', ['type' => 'delivery', 'address' => $user->address_delivery])

                </fieldset>

                @include('nina::checkout.delivery')

                @include('nina::checkout.parameters')

                @include('nina::checkout.extra')

            </div>

            <div class="col-md-5">

                @include('nina::checkout.summary')

            </div>

        </div>

    {!! Form::close() !!}

</div>

@endsection
