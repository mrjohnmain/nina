@extends('layouts.admin')

@section('content')

    <div class="row admin-menu">
        <div class="menu-item col-lg-6 col-md-6">
            <div class="card">
                <div class="card-header bg-red">
                    <div class="row">
                        <div class="col-sm-3">
                            <i class="fa fa-shopping-cart fa-5x"></i>
                        </div>
                        <div class="col-sm-9 text-right">
                            <div class="huge">{{ \App\Order::count() }}</div>
                            <div>Orders</div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.order.index') }}">
                    <div class="card-footer">
                        <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                        View Details
                    </div>
                </a>
            </div>
        </div>
        <div class="menu-item col-lg-6 col-md-6">
            <div class="card">
                <div class="card-header bg-orange">
                    <div class="row">
                        <div class="col-sm-3">
                            <i class="fa fa-comments fa-5x"></i>
                        </div>
                        <div class="col-sm-9 text-right">
                            <div class="huge">{{ \App\Help::open()->count() }}</div>
                            <div>Help Tickets</div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.help.index') }}">
                    <div class="card-footer">
                        <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                        View Details
                    </div>
                </a>
            </div>
        </div>
        <div class="menu-item col-lg-6 col-md-6">
            <div class="card">
                <div class="card-header bg-yellow">
                    <div class="row">
                        <div class="col-sm-3">
                            <i class="fa fa-money-bill fa-5x"></i>
                        </div>
                        <div class="col-sm-9 text-right">
                            <div class="huge">{{ \App\Payment::count() }}</div>
                            <div>Payments</div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.user.index') }}">
                    <div class="card-footer">
                        <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                        View Details
                    </div>
                </a>
            </div>
        </div>
        <div class="menu-item col-lg-6 col-md-6">
            <div class="card">
                <div class="card-header bg-green">
                    <div class="row">
                        <div class="col-sm-3">
                            <i class="fa fa-users fa-5x"></i>
                        </div>
                        <div class="col-sm-9 text-right">
                            <div class="huge">{{ \App\User::count() }}</div>
                            <div>Users</div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.user.index') }}">
                    <div class="card-footer">
                        <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                        View Details
                    </div>
                </a>
            </div>
        </div>
        <div class="menu-item col-lg-6 col-md-6">
            <div class="card">
                <div class="card-header bg-blue">
                    <div class="row">
                        <div class="col-sm-3">
                            <i class="fa fa-shopping-bag fa-5x"></i>
                        </div>
                        <div class="col-sm-9 text-right">
                            <div class="huge">{{ \App\Product::count() }}</div>
                            <div>Products</div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.product.index') }}">
                    <div class="card-footer">
                        <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                        View Details
                    </div>
                </a>
            </div>
        </div>
        <div class="menu-item col-lg-6 col-md-6">
            <div class="card">
                <div class="card-header bg-purple">
                    <div class="row">
                        <div class="col-sm-3">
                            <i class="fa fa-tags fa-5x"></i>
                        </div>
                        <div class="col-sm-9 text-right">
                            <div class="huge">{{ \App\Category::count() }}</div>
                            <div>Categories</div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.category.index') }}">
                    <div class="card-footer">
                        <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                        View Details
                    </div>
                </a>
            </div>
        </div>
    </div>

@endsection

@section('sidebar-content')

    {!! nl2br(htmlentities(\App\Text::textFromReference('admin'))) !!}

@endsection
