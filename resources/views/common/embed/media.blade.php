@if($media && $media->image)

    <div class="image-container">

        {!! Html::image(route($media->image->type . '.image.width', [$media->id, $media->image->id, 600]), $media->content, ['class' => '']) !!}

    </div>

@endif