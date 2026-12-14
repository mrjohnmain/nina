{{--
    A form for narrowing a listing by the fields in nina.json marked "filter": true, applied by its button. Each field
    can have several values ticked, and the listing remembers them until it is filtered again. Needs $type, such as
    product, and takes $category to only offer what is in it
--}}
{? $category ??= null ?}
{? $filters = \MrJohnMain\Nina\Library\Filters::forListing($type, $category) ?}

@if($filters->isNotEmpty())

    <form method="GET" action="{{ url()->current() }}" class="record-filters" role="search" aria-label="Filter">

        <input type="hidden" name="filtered" value="1">

        @foreach($filters as $key => $filter)

            {? $names = collect($filter->options)->only($filter->chosen) ?}

            <details class="record-filter">
                <summary>
                    <span class="record-filter-name">{{ $filter->name }}</span>
                    <span class="record-filter-chosen">{{ $names->isNotEmpty() ? $names->implode(', ') : 'Any' }}</span>
                </summary>

                <fieldset class="record-filter-options">
                    <legend class="visually-hidden">{{ $filter->name }}</legend>

                    @foreach($filter->options as $value => $name)
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="filter-{{ $key }}-{{ $loop->index }}" name="filter[{{ $key }}][]" value="{{ $value }}" @checked(in_array((string) $value, $filter->chosen, true))>
                            <label class="form-check-label" for="filter-{{ $key }}-{{ $loop->index }}">{{ $name }}</label>
                        </div>
                    @endforeach
                </fieldset>
            </details>

        @endforeach

        <div class="record-filters-actions">
            <button type="submit" class="btn btn-sm btn-primary record-filters-submit">Filter</button>

            @if($filters->contains(fn($filter) => $filter->chosen))
                <a href="{{ url()->current() }}?filtered=1" class="record-filters-clear">Clear</a>
            @endif
        </div>

    </form>

@endif
