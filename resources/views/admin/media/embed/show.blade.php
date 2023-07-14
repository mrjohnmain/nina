<div class="media-name-edit" data-url="{{ route('admin.media.name', $media->id) }}" data-id="{{ $media->id }}">

    <div class="mb-3 input-group">

        {!! Form::text('name', $media->name, ['class' => 'form-control required name']) !!}

        <div class="input-group-append">
            <button type="button" class="submit input-group-text btn btn-outline-secondary bg-primary text-white" title="Save name"><i class="fa fa-save"></i></button>
        </div>

    </div>

</div>

<div class="form-group media-detail">

    <label>
        Uploaded:
        <strong>{{ $media->created_at_date_formatted }}</strong>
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
