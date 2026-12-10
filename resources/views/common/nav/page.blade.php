@foreach(\MrJohnMain\Nina\Library\Component::enabled('page') ? Page::sequenced()->visible()->get() : [] as $page)

    <li class="nav-item">
        <a class="nav-link" href="{{ route('page.show', $page->reference) }}" title="{{ $page->name }}">{{ $page->name }}</a>
    </li>

@endforeach