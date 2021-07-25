@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

    <div class="gallery-listing-container">

        @include('nina::common.embed.galleries')

    </div>

@endsection
