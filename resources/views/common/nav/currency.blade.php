@if(\MrJohnMain\Nina\Library\Component::use('commerce'))

    <li class="nav-item d-flex align-items-center">

        @include('nina::common.embed.currency', ['id' => 'menu-currency'])

    </li>

@endif
