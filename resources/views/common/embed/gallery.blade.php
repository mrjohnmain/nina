<div class="card record-container">
    <div class="card-header">
        <h3 class="mb-0 clickable">
            <a href="{{ route('gallery.show', $gallery->id) }}" title="{{ $gallery->name }}">{{ $gallery->name }}</a>
        </h3>
    </div>
    <div class="card-body">

        <div class="row">
            <div class="col-md-2 col-sm-12 thumbnail-container">

                <a href="{{ route('gallery.show', $gallery->id) }}" title="{{ $gallery->name }}">
                    {!! Html::image(route('gallery.thumbnail', $gallery->id), $gallery->name . ' Thumbnail', ['class' => 'gallery-thumbnail']) !!}
                </a>

            </div>

        </div>
    </div>
</div>
