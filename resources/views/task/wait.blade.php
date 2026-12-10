@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

    <div class="container py-5 text-center">

        <div class="spinner-border mb-3" role="status" aria-hidden="true"></div>

        <p class="lead" role="status" aria-live="polite">Working on it. This can take up to a minute, and you can leave this page open while it finishes.</p>

        <noscript>
            <p><a href="{{ route('task.result', $task->id) }}">See if it has finished</a></p>
        </noscript>

    </div>

    <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
        (function check() {
            fetch(@json(route('task.show', $task->id)), { headers: { Accept: 'application/json' } })
                .then((response) => response.json())
                .then((state) => {
                    if (state.finished) {
                        window.location = state.result;
                    } else {
                        setTimeout(check, 1500);
                    }
                })
                .catch(() => setTimeout(check, 3000));
        })();
    </script>

@endsection
