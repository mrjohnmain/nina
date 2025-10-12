@if($video)

    <div class="video-container">

        <iframe src="https://www.youtube.com/embed/{{ $video->reference }}" title="{{ $video->name }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

    </div>

@endif