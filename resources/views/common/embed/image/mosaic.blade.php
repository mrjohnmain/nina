@if($parent->staticImages()->count() > 1)

    <div class="mosaic">

        @foreach($parent->staticImages as $image)

            {!! Html::image(route($image->type . '.image.height', [$parent->id, $image->id, 250]), $image->clean_filename, ['class' => 'tile', 'href' => route($image->type . '.image.height', [$parent->id, $image->id, 600]), 'modal-toggle', 'data-bs-target' => '#remote-modal-wide', 'data-bs-toggle' => 'modal']) !!}

        @endforeach

    </div>

@endif