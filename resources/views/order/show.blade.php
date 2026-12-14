@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

{{-- In assets rather than head, which a site's own layout uses for its fonts --}}
@section('assets')
    {{-- The address lets in anyone who has it, so must not be passed on --}}
    <meta name="robots" content="noindex">
    <meta name="referrer" content="no-referrer">
@endsection

@section('content')

<div class="container order-container">

    <h1>{{ $title }}</h1>

    @include('nina::order.status')

    @include('nina::order.details')

    @include('nina::order.addresses')

    @include('nina::order.parameters')

    @include('nina::order.extra')

    @auth
        <p><a href="{{ route('order.index') }}">All of your orders</a></p>
    @endauth

</div>

@endsection
