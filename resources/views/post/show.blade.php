@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="collatoral-show-container post-show-container">

    <div class="card">

        <div class="card-header">

            <h1>{{ $post->name }}</h1>

            @include('nina::common.embed.category.inline', ['parent' => $post])

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-2 col-sm-12 sub-section">
                    
                    <h3 class="publish-date">{{ $post->published_at->format(config('nina.date-format.post')) }}</h3>
                    <h4 class="author">{{ $post->user->alias }}</h4> 
                    
                    @include('nina::common.embed.tag.cloud', ['parent' => $post])

                </div>

                <div class="col-md-10 col-sm-12 main-section">

                    <div class="content-container">

                        {!! $post->content_parsed !!}

                    </div>

                    @include('nina::common.embed.tag.inline', ['parent' => $post])

                </div>

            </div>

        </div>

    </div>

    @if(config('nina.display.post.show.date') || config('nina.display.post.show.category'))

        <div class="row">

            @if(config('nina.display.post.show.date'))

                <div class="col-md-6 col-sm-12 post-container-publish-date">

                    <h4>Dates</h4>

                    @include('nina::common.embed.publish-date.all', ['type' => 'post'])

                </div>

            @endif

            @if(config('nina.display.post.show.category'))

                <div class="col-md-6 col-sm-12 post-container-category">

                    <h4>Categories</h4>

                    @include('nina::common.embed.category.all', ['categories' => Category::post(), 'type' => 'post'])

                </div>

            @endif

        </div>

    @endif

</div>

@endsection
