@foreach(\MrJohnMain\Nina\Library\Component::enabled('calendar') ? Calendar::active()->get() : [] as $calendar)

    <li class="nav-item">
        <a class="nav-link" href="{{ route('calendar.show', $calendar->id) }}" title="{{ __('nina::tooltip.menu.calendar') }}">{{ $calendar->name }}</a>
    </li>

@endforeach