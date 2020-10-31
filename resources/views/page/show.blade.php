@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="page-show-container">
    
    {!! $page->content_parsed !!}

</div>

@endsection
