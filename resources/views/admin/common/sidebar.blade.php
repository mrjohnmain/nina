<div class="card sidebar-menu">
    <div class="card-header ">Info / Actions</div>

    <div class="card-body">

        @yield('sidebar-actions')

        @hasSection('sidebar-actions')

            @hasSection('sidebar-links')

                <hr />

            @endif

        @endif

        @yield('sidebar-links')

        @hasSection('sidebar-content')

            <div class="form-text text-muted">

                @yield('sidebar-content')

            </div>

        @endif

        @if($text = __('nina::' . \Route::currentRouteName()))

            <hr />

            <div class="form-text text-muted">

                {!! $text !!}

            </div>

        @endif

    </div>

</div>