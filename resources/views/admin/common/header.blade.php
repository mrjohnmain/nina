{{-- The navigation. Areas are along the top, or along the bottom of a telephone, with the pages of the current one below. Needs $areas --}}
{? $current = $areas->firstWhere('active', true) ?}

<header class="admin-header">

    <div class="admin-bar">

        <a class="admin-brand" href="{{ route('home') }}" title="View the site">{{ config('nina.short-name', config('app.name')) }}</a>

        <nav class="admin-areas" aria-label="Areas">
            @foreach($areas as $name => $area)
                <a href="{{ $area['url'] }}" class="{{ $area['active'] ? 'active' : '' }}" @if($area['active']) aria-current="true" @endif>
                    <i class="fas fa-{{ $area['icon'] }}" aria-hidden="true"></i>
                    <span>{{ $name }}</span>
                    @if($area['count'])<span class="admin-count">{{ $area['count'] }}<span class="visually-hidden"> waiting</span></span>@endif
                </a>
            @endforeach
        </nav>

        <div class="admin-tools">

            {!! Form::open(['route' => ['admin.search.index'], 'method' => 'get', 'class' => 'admin-search', 'role' => 'search']) !!}
                <input type="search" name="search_term" value="{{ $search_term ?? '' }}" placeholder="Search" aria-label="Search" class="form-control form-control-sm">
            {!! Form::close() !!}

            <button type="button" class="admin-tool theme-toggle" aria-label="Use the dark theme">
                <i class="fas fa-moon" aria-hidden="true"></i>
            </button>

            <div class="dropdown">
                <button type="button" class="admin-tool dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user" aria-hidden="true"></i>
                    <span class="admin-name">{{ $user->name }}</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item modal-toggle" href="{{ route('user.edit') }}">{{ __('Profile') }}</a>
                    <a class="dropdown-item" href="{{ route('home') }}">View the site</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item post-link" href="{{ route('logout') }}">{{ __('Logout') }}</a>
                </div>
            </div>

        </div>

    </div>

    @if($current && $current['pages']->count() > 1)
        <nav class="admin-pages" aria-label="{{ $areas->search($current) }}">
            <div>
                @foreach($current['pages'] as $page)
                    <a href="{{ $page['url'] }}" class="{{ $page['active'] ? 'active' : '' }}" @if($page['active']) aria-current="page" @endif>{{ $page['name'] }}@if($page['count'])<span class="admin-count">{{ $page['count'] }}<span class="visually-hidden"> waiting</span></span>@endif</a>
                @endforeach
            </div>
        </nav>
    @endif

</header>
