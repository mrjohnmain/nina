@if($facebook = Setting::get('facebook'))

    <a class="social" href="https://www.facebook.com/{{ $facebook }}" target="_BLANK" title="{{ Information::get('site-name', config('app.name')) }} on Facebook">
        <i class="fab fa-facebook"></i>
    </a>

@endif

@if($instagram = Setting::get('instagram'))

    <a class="social" href="https://www.instagram.com/{{ $instagram }}" target="_BLANK" title="{{ Information::get('site-name', config('app.name')) }} on Instagram">
        <i class="fab fa-instagram"></i>
    </a>

@endif

@if($twitter = Setting::get('twitter'))

    <a class="social" href="https://www.twitter.com/{{ $twitter }}" target="_BLANK" title="{{ Information::get('site-name', config('app.name')) }} on Twitter">
        <i class="fab fa-twitter"></i>
    </a>

@endif

@if($linkedin = Setting::get('linkedin'))

    <a class="social" href="https://uk.linkedin.com/company/{{ $linkedin }}" target="_BLANK" title="{{ Information::get('site-name', config('app.name')) }} on LinkedIn">
        <i class="fab fa-linkedin"></i>
    </a>

@endif

@if($tiktok = Setting::get('tiktok'))

    <a class="social" href="https://www.tiktok.com/{{ $tiktok }}" target="_BLANK" title="{{ Information::get('site-name', config('app.name')) }} on TikTok">
        <i class="fab fa-tiktok"></i>
    </a>

@endif