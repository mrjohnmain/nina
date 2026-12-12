{{-- Before anything is drawn, so that a dark page does not flash white --}}
<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
    (function() {
        var theme = null;
        try { theme = localStorage.getItem('nina-admin-theme'); } catch(e) {}
        document.documentElement.setAttribute('data-bs-theme', theme || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));
    })();
</script>
