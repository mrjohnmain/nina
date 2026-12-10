@if($parent->media()->count() > 1)

    <div class="mosaic">

        @foreach($parent->media as $media)

            {!! Html::image(route($media->image->type . '.image.height', [$media->id, $media->image->id, 250]), $media->name, ['class' => 'tile', 'href' => route($image->type . '.image.height', [$media->id, $media->image->id, 600]), 'modal-toggle', 'data-bs-target' => '#remote-modal-1', 'data-bs-toggle' => 'modal']) !!}

        @endforeach

    </div>

@endif