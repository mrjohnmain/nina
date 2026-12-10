@if(($analytics = Setting::get('google-analytics')) && (!config('cookie-consent.enabled') || request()->hasCookie(config('cookie-consent.cookie_name'))))

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="//www.googletagmanager.com/gtag/js?id={{ $analytics }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', '{{ $analytics }}');
    </script>

@endif
