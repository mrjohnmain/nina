{{-- The title bar every widget has, which makes it look like an app of its own --}}
<div class="nina-app-bar" @if(\Illuminate\Support\Facades\Route::has('widget.usage')) data-usage-url="{{ route('widget.usage', 'WIDGET') }}" @endif>
    <span class="nina-app-icon" aria-hidden="true"><i class="fa-solid fa-{{ $icon }}"></i></span>
    <span class="nina-app-title">{{ $title }}</span>
    @if(!empty($aside))
        <span class="nina-app-aside">{{ $aside }}</span>
    @endif
</div>
