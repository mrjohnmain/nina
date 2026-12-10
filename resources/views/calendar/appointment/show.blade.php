@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="appointment-show-container">

    <h1>{{ $appointment->name }}</h1>

    <p>{{ $appointment->start_at }} - {{ $appointment->end_at }}</p>

    {!! $appointment->content_parsed !!}

</div>

@endsection
