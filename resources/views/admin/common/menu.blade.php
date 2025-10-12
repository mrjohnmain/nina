<nav class="sb-sidenav accordion sidebar navbar-nav bg-gradient">

    <!-- Sidebar -->
    <ul class="navbar navbar-expand navbar-nav bg-gradient-secondary accordion" id="admin-sidebar">

        <!-- Sidebar - Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('home') }}">
            <span class="sidebar-brand-icon rotate-n-15">
              <i class="fas fa-fw fa-cog"></i>
            </span>
            <span class="sidebar-brand-text">{{ config('nina.short-name', config('app.name')) }}</span>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider my-0">

        <!-- Nav Item - Dashboard -->
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.index') }}" title="Dashboard">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider">

        @if($user->isAdmin())

            <!-- Heading -->
            <div class="sidebar-heading">
                Core
            </div>

            <!-- Nav Item - Users -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.user.index') }}">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Users</span>
                </a>
            </li>

            @if(\MrJohnMain\Nina\Library\Component::use('registration'))

                <!-- Nav Item - Users -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.registration-token.index') }}">
                        <i class="fa fa-fw fa-user-plus"></i>
                        <span>Registration Tokens</span>
                    </a>
                </li>

            @endif

            @if(\MrJohnMain\Nina\Library\Component::use('form'))

                <!-- Nav Item - Form -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.response.index') }}">
                        <i class="fas fa-fw fa-edit"></i>
                        <span>Form Responses</span>
                    </a>
                </li>

            @endif

            @if(\MrJohnMain\Nina\Library\Component::use('text'))

                <!-- Nav Item - Site Text -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.text.index') }}">
                        <i class="fa fa-fw fa-pen"></i>
                        <span>Site Text</span>
                    </a>
                </li>

            @endif

            @if($user->isSuper())

                <!-- Nav Item - Information -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.information.index') }}" title="{{ __('tooltip.menu.information') }}">
                        <i class="fas fa-fw fa-scroll"></i>
                        <span>Site Information</span>
                    </a>
                </li>

                <!-- Nav Item - Settings -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.setting.index') }}">
                        <i class="fas fa-fw fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </li>

            @endif

            <!-- Divider -->
            <hr class="sidebar-divider">

            @if(\MrJohnMain\Nina\Library\Component::use('commerce') || \MrJohnMain\Nina\Library\Component::use('help'))

                <!-- Heading -->
                <div class="sidebar-heading">
                    Activity
                </div>

                @if(\MrJohnMain\Nina\Library\Component::use('commerce'))

                    <!-- Nav Item - Orders -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.order.index') }}">
                            <i class="fas fa-fw fa-shopping-cart"></i>
                            <span>Orders</span>
                        </a>
                    </li>

                    <!-- Nav Item - Payments -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.payment.index') }}">
                            <i class="fas fa-fw fa-money-bill"></i>
                            <span>Payments</span>
                        </a>
                    </li>

                @endif

                @if(\MrJohnMain\Nina\Library\Component::use('help'))

                    <!-- Nav Item - Help -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.help.index') }}">
                            <i class="fas fa-fw fa-comments"></i>
                            <span>Help</span>
                        </a>
                    </li>

                @endif

                <!-- Divider -->
                <hr class="sidebar-divider">

            @endif

        @endif

        <!-- Heading -->
        <div class="sidebar-heading">
            Content
        </div>

        @if(\MrJohnMain\Nina\Library\Component::use('post'))

            <!-- Nav Item - Post -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.post.index') }}">
                    <i class="fas fa-fw fa-file"></i>
                    <span>{{ config('nina.sections.post', 'Posts') }}</span>
                </a>
            </li>

        @endif

        @if(\MrJohnMain\Nina\Library\Component::use('page'))

            <!-- Nav Item - Page -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.page.index') }}">
                    <i class="fas fa-fw fa-folder"></i>
                    <span>{{ config('nina.sections.page', 'Pages') }}</span>
                </a>
            </li>

        @endif

        @if(\MrJohnMain\Nina\Library\Component::use('article'))

            <!-- Nav Item - Article -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.article.index') }}">
                    <i class="fas fa-fw fa-scroll"></i>
                    <span>{{ config('nina.sections.article', 'Articles') }}</span>
                </a>
            </li>

        @endif

        @if(\MrJohnMain\Nina\Library\Component::use('media'))

            <!-- Nav Item - Media -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.media.index') }}">
                    <i class="fa fa-fw fa-images"></i>
                    <span>{{ config('nina.sections.media', 'Media') }}</span>
                </a>
            </li>

        @endif

        @if(\MrJohnMain\Nina\Library\Component::use('gallery'))

            <!-- Nav Item - Gallery -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.gallery.index') }}">
                    <i class="fa fa-fw fa-images"></i>
                    <span>{{ config('nina.sections.gallery', 'Galleries') }}</span>
                </a>
            </li>

        @endif

        @if(\MrJohnMain\Nina\Library\Component::use('product') || \MrJohnMain\Nina\Library\Component::use('commerce'))

            <!-- Nav Item - Products Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" data-bs-toggle="collapse" data-bs-target="#product" aria-expanded="false" aria-controls="product">
                    <i class="fas fa-fw fa-shopping-bag"></i>
                    <span>{{ config('nina.sections.product', 'Products') }}</span>
                </a>
                <div id="product" class="collapse" data-bs-parent="#admin-sidebar">
                    <div class="bg-gradient-secondary py-2 collapse-inner">
                        {!! link_to_route('admin.product.index', 'Listing', [], ['class' => 'collapse-item active']) !!}
                        {!! link_to_route('admin.product-option-type.index', 'Option Types', [], ['class' => 'collapse-item']) !!}
                        {!! link_to_route('admin.product-attribute-type.index', 'Attribute Types', [], ['class' => 'collapse-item']) !!}
                    </div>
                </div>
            </li>

        @endif

        @if(\MrJohnMain\Nina\Library\Component::useCategories())

            <!-- Nav Item - Category -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.category.index') }}">
                    <i class="fas fa-fw fa-tags"></i>
                    <span>{{ config('nina.sections.category', 'Categories') }}</span>
                </a>
            </li>

        @endif

        @if(\MrJohnMain\Nina\Library\Component::use('faq'))

            <!-- Nav Item - FAQ -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.faq.index') }}">
                    <i class="fas fa-fw fa-question"></i>
                    <span>{{ config('nina.sections.faq', 'Faqs') }}</span>
                </a>
            </li>

        @endif

        @if(\MrJohnMain\Nina\Library\Component::use('link'))

            <!-- Nav Item - FAQ -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.link.index') }}">
                    <i class="fas fa-fw fa-link"></i>
                    <span>{{ config('nina.sections.link', 'Links') }}</span>
                </a>
            </li>

        @endif

        <!-- Divider -->
        <hr class="sidebar-divider">

        @if($user->isAdmin())

            @if(\MrJohnMain\Nina\Library\Component::use('product') || \MrJohnMain\Nina\Library\Component::use('commerce') ||
            \MrJohnMain\Nina\Library\Component::use('form') ||
            \MrJohnMain\Nina\Library\Component::use('calendar'))

                <!-- Heading -->
                <div class="sidebar-heading">
                    Management
                </div>

                @if(\MrJohnMain\Nina\Library\Component::use('calendar'))

                    <!-- Nav Item - Calendar -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.calendar.index') }}">
                            <i class="fa fa-fw fa-calendar"></i>
                            <span>{{ config('nina.sections.calendar', 'Calendars') }}</span>
                        </a>
                    </li>

                @endif

                @if(\MrJohnMain\Nina\Library\Component::use('form'))

                    <!-- Nav Item - Form -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.form.index') }}">
                            <i class="fas fa-fw fa-edit"></i>
                            <span>{{ config('nina.sections.form', 'Forms') }}</span>
                        </a>
                    </li>

                @endif

                @if(\MrJohnMain\Nina\Library\Component::use('commerce'))

                    <!-- Nav Item - Shop -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.shop.index') }}">
                            <i class="fas fa-fw fa-store"></i>
                            <span>{{ config('nina.sections.shop', 'Shops') }}</span>
                        </a>
                    </li>

                    <!-- Nav Item - Finance Collapse Menu -->
                    <li class="nav-item">
                        <a class="nav-link collapsed" data-bs-toggle="collapse" data-bs-target="#finance" aria-expanded="false" aria-controls="finance">
                            <i class="fas fa-fw fa-money-bill"></i>
                            <span>Finance</span>
                        </a>
                        <div id="finance" class="collapse" data-bs-parent="#admin-sidebar">
                            <div class="bg-gradient-secondary py-2 collapse-inner">
                                {!! link_to_route('admin.vat-rate.index', 'VAT Rates', [], ['class' => 'collapse-item active']) !!}
                                <div class="collapse-divider"></div>
                                {!! link_to_route('admin.currency.index', 'Currencies', [], ['class' => 'collapse-item']) !!}
                            </div>
                        </div>
                    </li>

                @endif

                <!-- Divider -->
                <hr class="sidebar-divider">

            @endif

                <!-- Heading -->
                <div class="sidebar-heading">
                    Utilities
                </div>

                <!-- Nav Item - Access Logs -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.image-modifier.index') }}">
                        <i class="fas fa-fw fa-images"></i>
                        <span>Image Modifier</span>
                    </a>
                </li>

                <!-- Divider -->
                <hr class="sidebar-divider">

            @if(\MrJohnMain\Nina\Library\Component::use('log'))

                <!-- Heading -->
                <div class="sidebar-heading">
                    Logging
                </div>

                <!-- Nav Item - Access Logs -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.log.access') }}">
                        <i class="fas fa-fw fa-chart-area"></i>
                        <span>Access</span>
                    </a>
                </li>

                <!-- Divider -->
                <hr class="sidebar-divider">

            @endif

            @if($user->isMega())

                <!-- Heading -->
                <div class="sidebar-heading">
                    Commits &amp; Releases
                </div>

                @if(config('app.env') == 'local')

                    <!-- Nav Item - Commits -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.version.commit') }}">
                            <i class="fas fa-fw fa-sign-in"></i>
                            <span>Commits</span>
                        </a>
                    </li>

                @endif

                <!-- Nav Item - Releases -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.version.release') }}">
                        <i class="fas fa-fw fa-sign-out"></i>
                        <span>Releases</span>
                    </a>
                </li>

            @endif

        @endif

        <!-- Sidebar Toggler (Sidebar) -->
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0 sidebar-toggle">
                <i class="fas fa-angle-left indicator"></i>
            </button>
        </div>

    </ul>
    <!-- End of Sidebar -->

</nav>