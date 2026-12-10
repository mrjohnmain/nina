@foreach(\MrJohnMain\Nina\Library\Component::enabled('link') ? Link::sequenced()->active()->get() : [] as $link)

    <li class="nav-item">
        {!! link_to($link->url, $link->name, ['target' => ($link->new_window ? '_BLANK' : ''), 'title' => $link->name, 'class' => 'nav-link']) !!}
    </li>

@endforeach