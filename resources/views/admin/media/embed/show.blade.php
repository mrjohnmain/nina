<h4>{{ $media->name }}</h4>

<div class="form-group media-detail">

    <label>
        Uploaded:
        <strong>{{ $media->created_at_date_parsed }}</strong>
    </label>

    <label>
        Dimensions:
        <strong>{{ $media->width }} x {{ $media->height }}</strong>
    </label>

    <label>
        Size:
        <strong>{{ $media->size }}</strong>
    </label>

</div>
