@if($parent->media()->count() > 1)

    <div class="mosaic">

        @foreach($parent->media as $media)

            {!! Html::image(route($media->image->type . '.image.height', [$media->id, $media->image->id, 250]), $media->name, ['class' => 'tile', 'href' => route('image.height', [$media->id, $media->image->id, 600]), 'modal-toggle', 'data-bs-target' => '#remote-modal-wide', 'data-bs-toggle' => 'modal']) !!}

        @endforeach

    </div>

@endif