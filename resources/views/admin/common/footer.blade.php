<footer class="admin-footer">

    NINA: InterNet Architecture &copy; {{ now()->format('Y') }} {!! link_to('https://www.firsthouseontheleft.com', 'First House on the Left', ['title' => 'First House on the Left', 'target' => '_BLANK']) !!}

</footer>

@include('nina::common.modal')
@include('nina::common.login')
@include('cookie-consent::index')