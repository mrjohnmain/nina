<footer class="admin-footer">

    <div class="copyright text-center my-auto">
        <span>NINA: InterNet Architecture &copy; {{ now()->format('Y') }} {!! link_to('https://www.firsthouseontheleft.com', 'First House on the Left', ['title' => 'First House on the Left', 'target' => '_BLANK']) !!}</span>
    </div>

</footer>

@include('nina::common.modal')
@include('nina::common.login')
@include('cookie-consent::index')