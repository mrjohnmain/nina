@if(config('nina.media-for-images'))

    @if($gallery->display == 'mosaic')

        @include('nina::common.embed.media.mosaic', ['parent' => $gallery])

    @elseif($gallery->display == 'carousel')

        @include('nina::common.embed.media.carousel', ['parent' => $gallery])

    @else

        @include('nina::common.embed.media.zoom', ['parent' => $gallery])

    @endif

@else

    @if($gallery->display == 'mosaic')

        @include('nina::common.embed.image.mosaic', ['parent' => $gallery])

    @elseif($gallery->display == 'carousel')

        @include('nina::common.embed.image.carousel', ['parent' => $gallery])

    @else

        @include('nina::common.embed.image.zoom', ['parent' => $gallery])

    @endif

@endif