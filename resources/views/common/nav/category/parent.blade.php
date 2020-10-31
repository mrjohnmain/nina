@if($categories && $categories->isNotEmpty())

    <ul class="dropdown-menu dropdown-menu-right shadow animated--grow-in">

        @foreach($categories as $category)

            <li class="nav-item dropdown-submenu">

                @if($category->nested && $category->nested->isNotEmpty())

                    <a class="nav-link" href="{{ route($type . '.category.index', $category->path) }}" role="button" aria-haspopup="true" aria-expanded="false" title="{{ $category->name }}">

                @else

                    <a class="nav-link" href="{{ route($type . '.category.index', $category->path) }}" title="{{ $category->name }}">

                @endif

                {{ $category->name }}</a>

                @include('nina::common.nav.category.parent', ['categories' => $category->nested, 'type' => $type])

                @if($category->id != $categories->last()->id)

                    <div class="dropdown-divider"></div>

                @endif

            </li>

        @endforeach

    </ul>

@endif