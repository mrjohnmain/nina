@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container post-show-container">

    <div class="card">

        <div class="card-header">

            <h1>{{ $post->name }}</h1>

            @include('nina::common.embed.category.inline', ['parent' => $post])

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-3 col-sm-12 sub-section">
                    
                    <h2 class="publish-date">{{ $post->published_at->format(config('nina.date-format.post')) }}</h2>
                    <h4 class="author">{{ $post->user->name }}</h4> 
                    
                    @include('nina::common.embed.tag.cloud', ['parent' => $post])

                </div>

                <div class="col-md-9 col-sm-12 main-section">

                    <div class="content-container">

                        {!! $post->content_parsed !!}

                    </div>

                    @include('nina::common.embed.tag.inline', ['parent' => $post])

                </div>

            </div>

        </div>

    </div>

    @include('nina::common.embed.category.all', ['categories' => Category::post()])

    @include('nina::common.embed.publish-date.all', ['type' => 'post'])

</div>



@endsection
