@if(\MrJohnMain\Nina\Library\Component::use('commerce'))

    <li class="nav-item">
        <a class="nav-link" href="{{ route('basket.index') }}" title="{{ __('nina::tooltip.menu.basket') }}">{{ __('Basket') }} <span class="badge bg-secondary basket-count">{{ Basket::count() }}</span></a>
    </li>

@endif
