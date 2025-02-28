@if(\Auth::check())

    <!-- Nav Item - User Information -->
    <li class="nav-item dropdown no-arrow">
        <a class="nav-link dropdown-toggle" href="#" id="user-dropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="mr-2 d-none d-lg-inline text-gray-600">{{ $user->name }}</span>
            <i class="far fa-user fa-fw"></i>
        </a>
        <!-- Dropdown - User Information -->
        <ul class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="user-dropdown">

            @if($user->isAuthor())

                <li>
                    <a class="dropdown-item" href="{{ route('admin.index') }}">
                        <i class="fas fa-cog fa-sm fa-fw mr-2 text-gray-400"></i>
                        {{ __('Admin') }}
                    </a>

                    <div class="dropdown-divider"></div>
                </li>

                <li>
                    <a class="dropdown-item modal-toggle" data-bs-toggle="modal" data-bs-target="#remote-modal" href="{{ route('admin.qr.index') }}" title="{{ __('tooltip.menu.qr') }}">
                        <i class="fas fa-cog fa-sm fa-fw mr-2 text-gray-400"></i>
                        {{ __('Qr') }}
                    </a>

                    <div class="dropdown-divider"></div>
                </li>

            @endif

            <li>
                <a class="dropdown-item modal-toggle" data-bs-toggle="modal" data-bs-target="#remote-modal" href="{{ route('user.edit') }}" title="{{ __('tooltip.menu.profile') }}">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    {{ __('Profile') }}
                </a>

                <div class="dropdown-divider"></div>
            </li>
            <li>

                <a class="dropdown-item" href="{{ route('logout') }}">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    {{ __('Logout') }}
                </a>
            </li>
        </ul>
    </li>

@else

    @if($login ?? false)

        <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}" title="Login">{{ __('Login') }}</a>
        </li>

    @endif

    @if($register ?? false)

        <li class="nav-item">
            <a class="nav-link" href="{{ route('register') }}" title="Register">{{ __('Register') }}</a>
        </li>

    @endif

@endif