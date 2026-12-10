@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="category-show-container">

    <h1>{{ $category->name }}</h1>

    {!! $category->content_parsed !!}

</div>

@endsection
