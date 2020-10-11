@if(($categories ?? false) && $categories->isNotEmpty())

    <div class="category-container category-container-all">

        <ul>

            @foreach($categories as $category)

                <li>

                    {!! link_to_route($type . '.category.index', $category->name, [$category->path]) !!}

                </li>

            @endforeach

        </ul>

    </div>

@endif