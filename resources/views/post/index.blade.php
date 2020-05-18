@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            @foreach($posts as $post)

                <div class="card">
                    <div class="card-header">{{ $post->name }}</div>

                    <div class="card-body">

                        {!! $post->content_parsed !!}

                    </div>
                </div>

            @endforeach

        </div>
    </div>
</div>

@endsection
