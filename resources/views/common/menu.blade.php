<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            {{ config('app.name', 'Laravel') }}
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav mr-auto">

            </ul>

            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ml-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}" title="{{ __('tooltip.menu.home') }}">{{ __('Home') }}</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('category.index') }}" title="{{ __('tooltip.menu.category') }}">{{ __('Categories') }}</a>
                </li>

                @foreach(\MrJohnMain\Nina\Models\Calendar::active()->get() as $calendar)

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('calendar.show', $calendar->id) }}" title="{{ __('tooltip.menu.calendar') }}">{{ $calendar->name }}</a>
                    </li>

                @endforeach

                @if(\MrJohnMain\Nina\Library\Component::use('faq'))

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('faq.index') }}" title="{{ __('tooltip.menu.faq') }}">{{ __('FAQs') }}</a>
                    </li>

                @endif

                <!-- Authentication Links -->
                @guest

                    @if(\MrJohnMain\Nina\Library\Component::use('user'))

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}" title="{{ __('tooltip.menu.login') }}">{{ __('Login') }}</a>
                        </li>

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}" title="{{ __('tooltip.menu.register') }}">{{ __('Register') }}</a>
                            </li>
                        @endif

                    @endif

                @else

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('help.index') }}" title="{{ __('tooltip.menu.help') }}">{{ __('Help') }}</a>
                    </li>

                    @if($user->admin)

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.index') }}" title="{{ __('tooltip.menu.admin') }}">{{ __('Administration') }}</a>
                        </li>

                    @endif

                    @if(\MrJohnMain\Nina\Library\Component::use('commerce'))

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('basket.index') }}" title="{{ __('tooltip.menu.basket') }}">{{ __('Basket') }}</a>
                        </li>

                    @endif

                    @if(\MrJohnMain\Nina\Library\Component::use('user'))

                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ $user->name }} <span class="caret"></span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">

                                <a class="dropdown-item modal-toggle" data-toggle="modal" data-target="#remote-modal" href="{{ route('user.edit') }}" title="{{ __('tooltip.menu.profile') }}">{{ __('Profile') }}</a>

                                <a class="dropdown-item" href="{{ route('logout') }}" title="{{ __('tooltip.menu.logout') }}">
                                    {{ __('Logout') }}
                                </a>

                            </div>
                        </li>

                    @endif

                @endguest
            </ul>
        </div>
    </div>
</nav>