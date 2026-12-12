@extends('nina::layouts.admin')

@section('content')

        <div class="tab-classic" role="tabpanel">

            <ul class="nav nav-tabs" role="tablist">

                <li class="nav-item">
                    <a class="nav-link active" data-bs-target="#overview" id="overview-tab" data-bs-toggle="tab" aria-controls="overview" aria-selected="true">Overview</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-target="#search" id="search-tab" data-bs-toggle="tab" aria-controls="search" aria-selected="true">Search</a>
                </li>

                @if(\MrJohnMain\Nina\Library\Component::use('post'))

                    <li class="nav-item">
                        <a class="nav-link" data-bs-target="#post" id="post-tab" data-bs-toggle="tab" aria-controls="post" aria-selected="true">Quick Post</a>
                    </li>

                @endif

            </ul>

            <div class="tab-content">

                <div class="tab-pane fade show active " id="overview" role="tabpanel" aria-labelledby="overview-tab">

                    <div class="admin-tiles">

                        @foreach(Menu::dashboard() as $menu)

                            <a href="{{ $menu['url'] }}" class="admin-tile">
                                <strong>{{ number_format($menu['count']) }}</strong>
                                <span><i class="fa {{ $menu['icon'] }}" aria-hidden="true"></i>{{ $menu['name'] }}</span>
                            </a>

                        @endforeach

                    </div>

                    <div class="row">

                        @include('nina::admin.site.charts')

                    </div>

                </div>

                <div class="tab-pane fade" id="search" role="tabpanel" aria-labelledby="search-tab">

                    <div class="card card-default">

                        <div class="card-header">
                            <i class="fa fa-search fa-fw"></i> Search
                        </div>

                        <div class="card-body">

                            {!! Form::open(['route' => ['admin.search.index'], 'method' => 'GET', 'class' => 'core-search']) !!}

                                <div class="input-group">

                                    {!! Form::text('search_term', $search_term ?? '', ['class' => 'form-control search-term', 'placeholder' => 'Enter Search Term Here']) !!}

                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit" title="Search">
                                            <i class="fas fa-search fa-sm"></i>
                                        </button>

                                        <button class="btn btn-secondary clear" type="button" href=" {{ route('admin.search.clear') }}" title="Clear Search">
                                            <i class="fas fa-eraser fa-sm"></i>
                                        </button>

                                    </div>

                                </div>

                            {!! Form::close() !!}

                            <div class="core-search-container mt-3">

                                @include('nina::admin.search')

                            </div>

                            <div class="form-text text-muted">
                                You may use this search to find any User, or editable content
                            </div>
                        </div>

                    </div>

                </div>

                @if(\MrJohnMain\Nina\Library\Component::use('post'))

                    <div class="tab-pane fade" id="post" role="tabpanel" aria-labelledby="post-tab">

                        <div class="row">

                            <div class="col-sm-12">

                                <div class="card card-default">

                                    <div class="card-header">
                                        <i class="fa fa-file fa-fw"></i> Quick Post Creator
                                    </div>

                                    <div class="card-body post-quick" data-url="{{ route('admin.post.quick') }}">

                                        @include('nina::admin.post.quick', ['post' => new \MrJohnMain\Nina\Models\Post])

                                    </div>
                                    
                                </div>

                            </div>

                        </div>

                    </div>

                @endif

            </div>

        </div>


@endsection

@section('sidebar-content')

    {!! nl2br(htmlentities(\MrJohnMain\Nina\Models\Text::textFromReference('admin'))) !!}

@endsection
