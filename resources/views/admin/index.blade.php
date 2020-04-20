@extends('layouts.admin')

@section('content')

    <div class="row admin-menu">

        <div class="menu-item col-lg-6 col-md-6">
            <div class="card">
                <div class="card-header bg-{{ $colors[$index++] }}">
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

        @if(\App\Library\Component::use('registration'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-comments fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \App\RegistrationToken::available()->count() }}</div>
                                <div>Registration Tokens</div>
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

        @endif

        @if(\App\Library\Component::use('page'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-folder fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \App\Page::count() }}</div>
                                <div>Pages</div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.page.index') }}">
                        <div class="card-footer">
                            <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                            View Details
                        </div>
                    </a>
                </div>
            </div>

        @endif

        @if(\App\Library\Component::use('post'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-file fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \App\Post::count() }}</div>
                                <div>Posts</div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.post.index') }}">
                        <div class="card-footer">
                            <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                            View Details
                        </div>
                    </a>
                </div>
            </div>

        @endif

        @if(\App\Library\Component::use('article'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-scroll fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \App\Article::count() }}</div>
                                <div>Articles</div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.article.index') }}">
                        <div class="card-footer">
                            <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                            View Details
                        </div>
                    </a>
                </div>
            </div>

        @endif

        @if(\App\Library\Component::use('text'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-pen fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \App\Text::count() }}</div>
                                <div>Site Text</div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.text.index') }}">
                        <div class="card-footer">
                            <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                            View Details
                        </div>
                    </a>
                </div>
            </div>

        @endif

        @if(\App\Library\Component::useCategories())

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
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

        @endif

        @if(\App\Library\Component::use('product'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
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

        @endif

        @if(\App\Library\Component::use('commerce'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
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
                    <div class="card-header bg-{{ $colors[$index++] }}">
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
                    <a href="{{ route('admin.payment.index') }}">
                        <div class="card-footer">
                            <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                            View Details
                        </div>
                    </a>
                </div>
            </div>

        @endif

        @if(\App\Library\Component::use('help'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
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

        @endif

        @if(\App\Library\Component::use('faq'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-question fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \App\Faq::count() }}</div>
                                <div>FAQs</div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.faq.index') }}">
                        <div class="card-footer">
                            <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                            View Details
                        </div>
                    </a>
                </div>
            </div>

        @endif

    </div>

@endsection

@section('sidebar-content')

    {!! nl2br(htmlentities(\App\Text::textFromReference('admin'))) !!}

@endsection
