@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="home-container">

    <h1>{{ config('app.name') }}</h1>

</div>

@endsection
