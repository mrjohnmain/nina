@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="gallery-show-container">

    <div class="card">

        <div class="card-header">

            <h1>{{ $gallery->name }}</h1>

        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-9 col-sm-12 main-section">

                    <div class="main-image-container">

                        @if($gallery->display == 'mosaic')

                            @include('nina::common.embed.image.mosaic', ['parent' => $gallery])

                        @elseif($gallery->display == 'carousel')

                            @include('nina::common.embed.image.carousel', ['parent' => $gallery])

                        @else

                            @include('nina::common.embed.image.zoom', ['parent' => $gallery])

                        @endif

                    </div>

                </div>

                <div class="col-md-3 col-sm-12 content-container">

                    {!! $gallery->content_parsed !!}

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
