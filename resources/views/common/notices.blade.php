@if(!empty($errors) && $errors->all())
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            window.nina.notification.errorNoticePopup(`{{ is_string($errors) ? $errors : implode("\n", $errors->all()) }}`);
        });
    </script>
@endif

@if(session()->has('error'))
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            window.nina.notification.errorNoticePopup(`{{ is_array(session('error')) ? implode("\n", session('error')) : session('error') }}`);
        });
    </script>
@endif

@if(session()->has('error-persist'))
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            window.nina.notification.errorNoticePopup(`{{ is_array(session('error-persist')) ? implode("\n", session('error-persist')) : session('error-persist') }}`, true);
        });
    </script>
@endif

@if(session()->has('alert'))
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            window.nina.notification.alertNoticePopup(`{{ is_array(session('alert')) ? implode("\n", session('alert')) : session('alert') }}`);
        });
    </script>
@endif

@if(session()->has('alert-persist'))
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            window.nina.notification.alertNoticePopup(`{{ is_array(session('alert-persist')) ? implode("\n", session('alert-persist')) : session('alert-persist') }}`, true);
        });
    </script>
@endif

@if(session()->has('message'))
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            window.nina.notification.successNoticePopup(`{{ is_array(session('message')) ? implode("\n", session('message')) : session('message') }}`);
        });
    </script>
@endif

@if(session()->has('message-persist'))
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            window.nina.notification.successNoticePopup(`{{ is_array(session('message-persist')) ? implode("\n", session('message-persist')) : session('message') }}`, true);
        });
    </script>
@endif

@if(session()->has('status'))
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            window.nina.notification.successNoticePopup(`{{ is_array(session('status')) ? implode("\n", session('status')) : session('status') }}`);
        });
    </script>
@endif