@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container newsletter-container">

    <h1>{{ $title }}</h1>

    @if($done)

        <p>{{ $done }}</p>

    @else

        <p>{{ $ask }}</p>

        <form method="post" action="{{ $action }}">
            @csrf
            <button class="btn btn-primary" type="submit">{{ $button }}</button>
        </form>

    @endif

</div>

@endsection
