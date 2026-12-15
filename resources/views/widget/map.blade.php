<div class="widget nina-app nina-map">

    @include('nina::widget.partials.bar', ['icon' => 'map-location-dot', 'title' => __('nina::widget.map')])

    <div class="ratio ratio-16x9">
        <iframe src="{{ $embed }}" title="{{ __('nina::map.title', ['place' => $place]) }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>

    <div class="nina-app-foot"><a href="{{ $link }}" rel="noopener" target="_blank">{{ __('nina::map.open') }} <i class="fa-solid fa-arrow-up-right-from-square ms-1" aria-hidden="true"></i></a></div>

</div>
