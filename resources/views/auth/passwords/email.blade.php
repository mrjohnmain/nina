@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app', ['body_class' => 'auth'])

@section('content')

<div class="container auth-page password-email-page">
    <div class="card">
        <div class="card-header"><h1>{{ __('Reset Password') }}</h1></div>

        <div class="card-body">

            @if(session('status'))
                <div class="alert alert-success" role="alert">{{ session('status') }}</div>
            @endif

            <p class="auth-intro">{!! __('nina::sidebar.auth.password.email') !!}</p>

            {!! Form::open(['route' => ['password.email'], 'method' => 'POST', 'class' => 'password-email auth']) !!}

                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('E-Mail Address') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')<div class="invalid-feedback" role="alert">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">{{ __('Send Password Reset Link') }}</button>

            {!! Form::close() !!}

            <p class="auth-switch">Remembered it? <a href="{{ route('login') }}">{{ __('Login') }}</a></p>

        </div>
    </div>
</div>

@endsection
