@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">

            @foreach($categories as $category)

                <div class="card">
                    <div class="card-header">{{ $category->name }}</div>

                    <div class="card-body">

                        {!! $category->content_parsed !!}

                    </div>
                </div>

            @endforeach

        </div>
    </div>
</div>

@endsection
