
<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Search -->
    {!! Form::open(['route' => ['admin.search.index'], 'method' => 'get', 'class' => 'd-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search']) !!}

        <div class="input-group">

          {!! Form::text('search_term', ($search_term ?? ''), ['class' => 'form-control bg-light border-0 small', 'placeholder' => 'Search for...', 'aria-label' => 'Search']) !!}

            <div class="input-group-append">
                <button class="btn btn-primary" type="submit" title="Search">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>

    {!! Form::close() !!}

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">

        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
        <li class="nav-item dropdown no-arrow d-sm-none">

            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-search fa-fw"></i>
            </a>

            <!-- Dropdown - Messages -->
            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">

                {!! Form::open(['route' => ['admin.search.index'], 'method' => 'get', 'class' => 'd-none d-sm-inline-block  mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search']) !!}

                    <div class="input-group">

                        {!! Form::text('search_term', ($search_term ?? ''), ['class' => 'form-control bg-light border-0 small', 'placeholder' => 'Search for...', 'aria-label' => 'Search']) !!}

                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit" title="Search">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>

                    </div>

                {!! Form::close() !!}

            </div>

        </li>

        @if(\MrJohnMain\Nina\Library\Component::use('commerce'))

            <!-- Nav Item - Orders -->
            <li class="nav-item dropdown no-arrow mx-1">
                <a class="nav-link dropdown-toggle" href="#" id="new-order" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-shopping-cart fa-fw"></i>
                    <!-- Counter - Orders -->
                    <span class="badge badge-danger badge-counter">{{ \MrJohnMain\Nina\Models\Order::new()->count() }}</span>
                </a>
                <!-- Dropdown - Orders -->
                <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="new-order">
                    <label class="dropdown-header">
                        New Orders
                    </label>

                    @foreach(\MrJohnMain\Nina\Models\Order::new()->ordered()->limit(10) as $order)

                        <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.order.show', $order->id) }}">
                            <div class="mr-3">
                                <div class="icon-circle bg-primary">
                                    <i class="fas fa-file-alt text-white"></i>
                                </div>
                            </div>
                            <div>
                                <div class="small text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</div>
                                <span class="font-weight-bold">{{ $order->user->name }} ({{ $order->items()->count() . ' ' . str_plural('Product', $order->items()->count()) }})</span>
                            </div>
                        </a>

                    @endforeach

                    <a class="dropdown-item text-center small text-gray-500" href="{{ route('admin.order.index') }}">All Orders</a>
                </div>
            </li>

        @endif

        @if(\MrJohnMain\Nina\Library\Component::use('help'))

            <!-- Nav Item - Help -->
            <li class="nav-item dropdown no-arrow mx-1">

                <a class="nav-link dropdown-toggle" href="#" id="open-help" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-comments fa-fw"></i>
                    <!-- Counter - Help -->
                    <span class="badge badge-danger badge-counter">{{ \MrJohnMain\Nina\Models\Help::open()->count() }}</span>
                </a>

                <!-- Dropdown - Help -->
                <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="open-help">
                    <label class="dropdown-header">
                        Help Requests
                    </label>

                    @foreach(\MrJohnMain\Nina\Models\Help::open()->ordered()->limit(10) as $help)

                        <a class="dropdown-item d-flex align-items-center" href="#">
                            <div class="dropdown-list-image mr-3">
                                <img class="rounded-circle" src="https://source.unsplash.com/fn_BT9fwg_E/60x60" alt="">
                                <div class="status-indicator bg-success"></div>
                            </div>
                            <div class="font-weight-bold">
                                <div class="text-truncate">{{ Str::limit($help->content, 6) }}</div>
                                <div class="small text-gray-500">{{ $help->user->name }}</div>
                            </div>
                        </a>

                    @endforeach

                    <a class="dropdown-item text-center small text-gray-500" href="{{ route('admin.help.index') }}">All Help Requests</a>
                </div>

            </li>

        @endif

        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="user-dropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ $user->name }}</span>
                <i class="far fa-user fa-fw"></i>
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="user-dropdown">
                <a class="dropdown-item modal-toggle" data-toggle="modal" data-target="#remote-modal" href="{{ route('user.edit') }}" title="{{ __('tooltip.menu.profile') }}">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    {{ __('Profile') }}
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="{{ route('logout') }}">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    {{ __('Logout') }}
                </a>
            </div>
        </li>

    </ul>

</nav>