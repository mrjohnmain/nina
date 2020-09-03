@if($categories ?? false && $base_category ?? false)

    <div class="category-container">

        <ul>

            <li>
                {!! link_to_route('home', 'Home', [], ['title' => 'Home']) !!}
            </li>

            @foreach($categories as $category)

                <li>

                    @if(($base_category ?? false) && $category->id == $base_category->id)

                        {{ $category->name }}

                    @else

                        {!! link_to_route($type . '.category.index', $category->name, [$category->path]) !!}

                    @endif

                </li>

            @endforeach

        </ul>

    </div>

@endif