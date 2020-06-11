@extends('nina::layouts.admin')

@section('content')

    {? $index = 0 ?}

    <!-- /.row -->
    <div class="row">

        <div class="col-lg-12">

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

                    <div class="core-search-container margin-top">

                        @include('nina::admin.search')

                    </div>

                    <div class="form-text text-muted">
                        You may use this search to find any User, or editable content
                    </div>
                </div>

            </div>

            <hr />

        </div>

    </div>

    <div class="row admin-menu">

        @foreach(Menu::dashboard() as $menu)

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <a href="{{ $menu['url'] }}">
                                    <i class="fa {{ $menu['icon'] }} fa-5x"></i>
                                </a>
                            </div>
                            <div class="col-sm-9 text-right">
                                <a href="{{ $menu['url'] }}">
                                    <div class="huge">{{ $menu['count'] }}</div>
                                    <div>{{ $menu['name'] }}</div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <a href="{{ $menu['url'] }}">
                        <div class="card-footer">
                            <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                            View Details
                        </div>
                    </a>
                </div>
            </div>

        @endforeach

    </div>

@endsection

@section('sidebar-content')

    {!! nl2br(htmlentities(\MrJohnMain\Nina\Models\Text::textFromReference('admin'))) !!}

@endsection
