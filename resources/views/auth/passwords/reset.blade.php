@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app', ['body_class' => 'auth'])

@section('content')

<div class="container auth-page password-reset-page">
    <div class="card">
        <div class="card-header"><h1>{{ __('Set Password') }}</h1></div>

        <div class="card-body">

            <p class="auth-intro">{!! __('nina::sidebar.auth.password.reset') !!}</p>

            {!! Form::open(['route' => ['password.update'], 'method' => 'POST', 'class' => 'password-update auth']) !!}

                <input type="hidden" name="token" value="{{ $token }}">
                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('E-Mail Address') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                    @error('email')<div class="invalid-feedback" role="alert">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('Password') }}</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                    @error('password')<div class="invalid-feedback" role="alert">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn btn-primary w-100">{{ __('Set Password') }}</button>

            {!! Form::close() !!}

        </div>
    </div>
</div>

@endsection
