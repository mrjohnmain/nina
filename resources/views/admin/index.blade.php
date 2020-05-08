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

        @if($user->isAdmin())

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-users fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \MrJohnMain\Nina\Models\User::count() }}</div>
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

            @if(\MrJohnMain\Nina\Library\Component::use('registration'))

                <div class="menu-item col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-header bg-{{ $colors[$index++] }}">
                            <div class="row">
                                <div class="col-sm-3">
                                    <i class="fa fa-comments fa-5x"></i>
                                </div>
                                <div class="col-sm-9 text-right">
                                    <div class="huge">{{ \MrJohnMain\Nina\Models\RegistrationToken::available()->count() }}</div>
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

            @if(\MrJohnMain\Nina\Library\Component::use('form'))

                <div class="menu-item col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-header bg-{{ $colors[$index++] }}">
                            <div class="row">
                                <div class="col-sm-3">
                                    <i class="fa fa-edit fa-5x"></i>
                                </div>
                                <div class="col-sm-9 text-right">
                                    <div class="huge">{{ \MrJohnMain\Nina\Models\Form::count() }}</div>
                                    <div>Forms</div>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('admin.form.index') }}">
                            <div class="card-footer">
                                <span class="float-right"><i class="fa fa-arrow-circle-right"></i></span>
                                View Details
                            </div>
                        </a>
                    </div>
                </div>

            @endif

        @endif

        @if(\MrJohnMain\Nina\Library\Component::use('page'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-folder fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \MrJohnMain\Nina\Models\Page::count() }}</div>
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

        @if(\MrJohnMain\Nina\Library\Component::use('post'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-file fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \MrJohnMain\Nina\Models\Post::count() }}</div>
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

        @if(\MrJohnMain\Nina\Library\Component::use('article'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-scroll fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \MrJohnMain\Nina\Models\Article::count() }}</div>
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

        @if(\MrJohnMain\Nina\Library\Component::use('text'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-pen fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \MrJohnMain\Nina\Models\Text::count() }}</div>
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

        @if(\MrJohnMain\Nina\Library\Component::useCategories())

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-tags fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \MrJohnMain\Nina\Models\Category::count() }}</div>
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

        @if(\MrJohnMain\Nina\Library\Component::use('faq'))

            <div class="menu-item col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-header bg-{{ $colors[$index++] }}">
                        <div class="row">
                            <div class="col-sm-3">
                                <i class="fa fa-question fa-5x"></i>
                            </div>
                            <div class="col-sm-9 text-right">
                                <div class="huge">{{ \MrJohnMain\Nina\Models\Faq::count() }}</div>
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

        @if($user->isAdmin())

            @if(\MrJohnMain\Nina\Library\Component::use('product'))

                <div class="menu-item col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-header bg-{{ $colors[$index++] }}">
                            <div class="row">
                                <div class="col-sm-3">
                                    <i class="fa fa-shopping-bag fa-5x"></i>
                                </div>
                                <div class="col-sm-9 text-right">
                                    <div class="huge">{{ \MrJohnMain\Nina\Models\Product::count() }}</div>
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

            @if(\MrJohnMain\Nina\Library\Component::use('commerce'))

                <div class="menu-item col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-header bg-{{ $colors[$index++] }}">
                            <div class="row">
                                <div class="col-sm-3">
                                    <i class="fa fa-shopping-cart fa-5x"></i>
                                </div>
                                <div class="col-sm-9 text-right">
                                    <div class="huge">{{ \MrJohnMain\Nina\Models\Order::count() }}</div>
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
                                    <div class="huge">{{ \MrJohnMain\Nina\Models\Payment::count() }}</div>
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

            @if(\MrJohnMain\Nina\Library\Component::use('help'))

                <div class="menu-item col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-header bg-{{ $colors[$index++] }}">
                            <div class="row">
                                <div class="col-sm-3">
                                    <i class="fa fa-comments fa-5x"></i>
                                </div>
                                <div class="col-sm-9 text-right">
                                    <div class="huge">{{ \MrJohnMain\Nina\Models\Help::open()->count() }}</div>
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

        @endif

    </div>

@endsection

@section('sidebar-content')

    {!! nl2br(htmlentities(\MrJohnMain\Nina\Models\Text::textFromReference('admin'))) !!}

@endsection
