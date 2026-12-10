<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            {{ config('app.name', 'Laravel') }}
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav me-auto">

            </ul>

            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}" title="{{ __('nina::tooltip.menu.home') }}">{{ __('Home') }}</a>
                </li>

                @if(Route::has('category.index'))

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('category.index') }}" title="{{ __('nina::tooltip.menu.category') }}">{{ __('Categories') }}</a>
                </li>

                @endif

                @if(\MrJohnMain\Nina\Library\Component::use('faq'))

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('faq.index') }}" title="{{ __('nina::tooltip.menu.faq') }}">{{ __('FAQs') }}</a>
                    </li>

                @endif

                @include('nina::common.nav.page')

                @include('nina::common.nav.calendar')

                <!-- Authentication Links -->
                @guest

                    @if(\MrJohnMain\Nina\Library\Component::use('user'))

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}" title="{{ __('nina::tooltip.menu.login') }}">{{ __('Login') }}</a>
                        </li>

                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}" title="{{ __('nina::tooltip.menu.register') }}">{{ __('Register') }}</a>
                            </li>
                        @endif

                    @endif

                @else

                    @if(Route::has('help.index'))

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('help.index') }}" title="{{ __('nina::tooltip.menu.help') }}">{{ __('Help') }}</a>
                    </li>

                    @endif

                    @if($user->isAdmin())

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.index') }}" title="{{ __('nina::tooltip.menu.admin') }}">{{ __('Administration') }}</a>
                        </li>

                    @endif

                    @if(\MrJohnMain\Nina\Library\Component::use('commerce'))

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('basket.index') }}" title="{{ __('nina::tooltip.menu.basket') }}">{{ __('Basket') }}</a>
                        </li>

                    @endif

                    @if(\MrJohnMain\Nina\Library\Component::use('user'))

                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ $user->name }} <span class="caret"></span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">

                                <a class="dropdown-item modal-toggle" data-bs-target="#remote-modal" href="{{ route('user.edit') }}" title="{{ __('nina::tooltip.menu.profile') }}">{{ __('Profile') }}</a>

                                <a class="dropdown-item post-link" href="{{ route('logout') }}" title="{{ __('nina::tooltip.menu.logout') }}">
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