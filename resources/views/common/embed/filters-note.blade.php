{{--
    On a record's own page, what the listings it is in were last filtered by, with a way back to them. Needs $record
--}}
{? $listings = \MrJohnMain\Nina\Library\Filters::remembered($record) ?}

@foreach($listings as $listing)

    <div class="record-filters-note">
        <span class="record-filters-note-label">{{ $listing['name'] }} filtered by</span>
        @foreach($listing['chosen'] as $field => $values)
            <span class="record-filters-note-chosen">{{ $field }}: {{ implode(', ', $values) }}</span>
        @endforeach
        @unless($listing['matches'])
            <span class="record-filters-note-outside">Not in the filtered list</span>
        @endunless
        <a href="{{ $listing['url'] }}">Back to the filtered list</a>
    </div>

@endforeach
