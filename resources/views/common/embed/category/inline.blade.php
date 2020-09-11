@if($parent->visible_categories->isNotEmpty())

    <div class="category-container category-container-inline">

        <ul>

            @foreach($parent->visible_categories as $category)

                <li>

                    {!! link_to_route($parent->type . '.category.index', $category->name, [$category->path]) !!}

                </li>

            @endforeach

        </ul>

    </div>

@endif