<div class="category-container">

    <ul class="category-nav">

        @foreach($categories as $category)

            <li>

                @if($category->id == $base_category->id)

                    {{ $category->name }}

                @else

                    {!! link_to_route($type . '.category.index', $category->name, $category->path) !!}

                @endif

            </li>

        @endforeach

    </ul>

</div>