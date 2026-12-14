@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app', ['body_class' => 'auth'])

@section('content')

<div class="container auth-page password-confirm-page">
    <div class="card">
        <div class="card-header"><h1>{{ __('Confirm Password') }}</h1></div>

        <div class="card-body">

            <p class="auth-intro">{!! __('nina::sidebar.auth.password.confirm') !!}</p>

            {!! Form::open(['route' => ['password.confirm'], 'method' => 'POST', 'class' => 'password-confirm auth']) !!}

                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" autofocus>
                    @error('password')<div class="invalid-feedback" role="alert">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">{{ __('Confirm Password') }}</button>

            {!! Form::close() !!}

            @if(Route::has('password.request'))
                <p class="auth-switch"><a href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a></p>
            @endif

        </div>
    </div>
</div>

@endsection
