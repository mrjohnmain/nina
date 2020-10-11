@if(($categories ?? false) && $categories->isNotEmpty())

    <div class="category-container category-container-navigation">

        <ul>

            @if($show_home ?? false)

                <li>
                    {!! link_to_route('home', 'Home', [], ['title' => 'Home']) !!}
                </li>

            @endif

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