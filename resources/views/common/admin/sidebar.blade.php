<div class="card sidebar-menu">
    <div class="card-header">Admin Menu</div>

    <div class="card-body">

        @yield('sidebar-actions')

        @hasSection('sidebar-actions')

            <hr />

        @endif
        
        <ul class="list-unstyled">

            <li>{!! link_to_route('admin.index', 'Dashboard', [], ['title' => 'Administration Dashboard']) !!}</li>

            <li>{!! link_to_route('admin.user.index', 'Users', [], ['title' => 'Click to manage users']) !!}</li>

            <li>{!! link_to_route('admin.product.index', 'Products', [], ['title' => 'Click to manage products']) !!}</li>

            <li>{!! link_to_route('admin.category.index', 'Categories', [], ['title' => 'Click to manage categories']) !!}</li>

            <li>{!! link_to_route('admin.help.index', 'Help Tickets', [], ['title' => 'Click to manage help tickets']) !!}</li>

            <li>{!! link_to_route('admin.faq.index', 'FAQs', [], ['title' => 'Click to manage FAQs']) !!}</li>

            <li>{!! link_to_route('admin.text.index', 'Site Text', [], ['title' => 'Click to manage site text']) !!}</li>

            <li>{!! link_to_route('admin.vat-rate.index', 'VAT Rates', [], ['title' => 'Click to manage VAT Rates']) !!}</li>

            <li>{!! link_to_route('admin.currency.index', 'Currencies', [], ['title' => 'Click to manage currencies']) !!}</li>

            <li>{!! link_to_route('admin.log.index', 'Logs', [], ['title' => 'Click to view logs']) !!}</li>

        </ul>

        @hasSection('sidebar-content')

            <div class="form-text text-muted">

                @yield('sidebar-content')

            </div>

        @endif

    </div>

</div>