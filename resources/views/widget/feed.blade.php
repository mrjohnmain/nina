<div class="widget nina-app nina-feed">

    @include('nina::widget.partials.bar', ['icon' => 'newspaper', 'title' => __('nina::widget.feed')])

    <div class="nina-app-body">

        @forelse($records as $record)

            <a class="nina-feed-item" href="{{ $record->category_url ?: $record->url }}">
                <h3>{{ $record->name }}</h3>
                @if($record->published_at)
                    <span class="d-block nina-app-muted small"><time datetime="{{ $record->published_at->toIso8601String() }}">{{ $record->published_at->format('j F Y') }}</time></span>
                @endif
                @if($summary = \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($record->abstract ?: $record->content))), 140))
                    <span class="d-block small mt-1">{{ $summary }}</span>
                @endif
            </a>

        @empty

            <p class="nina-app-empty mb-0">{{ __('nina::feed.empty') }}</p>

        @endforelse

    </div>

    @if($records->isNotEmpty() && \Illuminate\Support\Facades\Route::has($type . '.index'))
        <div class="nina-app-foot"><a href="{{ route($type . '.index') }}">{{ __('nina::feed.all') }}</a></div>
    @endif

</div>
