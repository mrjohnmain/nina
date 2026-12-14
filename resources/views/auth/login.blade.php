@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app', ['body_class' => 'auth'])

@section('content')

<div class="container auth-page login-page">
    <div class="card">
        <div class="card-header"><h1>{{ __('Login') }}</h1></div>

        <div class="card-body">

            <p class="auth-intro">{!! __('nina::sidebar.auth.login') !!}</p>

            {!! Form::open(['route' => ['login'], 'method' => 'POST', 'class' => 'login auth']) !!}

                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('E-Mail Address') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')<div class="invalid-feedback" role="alert">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                    @error('password')<div class="invalid-feedback" role="alert">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3 form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                    <label class="form-check-label" for="remember">{{ __('Remember Me') }}</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">{{ __('Login') }}</button>

            {!! Form::close() !!}

            @if(Route::has('password.request'))
                <p class="auth-switch"><a href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a></p>
            @endif

            @if(config('nina.registration.mode') === 'open' && Route::has('register'))
                <p class="auth-switch">New here? <a href="{{ route('register') }}">Create an account</a></p>
            @endif

        </div>
    </div>
</div>

@endsection
