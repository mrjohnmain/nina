@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app', ['body_class' => 'auth'])

@section('assets')
    @if(config('nina.registration.captcha') && empty($registration_token) && !app()->isLocal())
        {!! NoCaptcha::renderJs() !!}
    @endif
@endsection

@section('content')

<div class="container auth-page register-page">
    <div class="card">
        <div class="card-header"><h1>Create your account</h1></div>

        <div class="card-body">

            {!! Form::open(['route' => ['register'], 'method' => 'POST', 'class' => 'register auth']) !!}

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                @if(empty($registration_token) && config('nina.registration.mode') !== 'open')
                    <div class="mb-3">
                        <label for="reference" class="form-label">Registration code</label>
                        <input id="reference" type="text" class="form-control @error('reference') is-invalid @enderror" name="reference" value="{{ old('reference') }}" required>
                        @error('reference')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                @endif

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>

                    @if(!empty($registration_token))
                        <input type="hidden" name="reference" value="{{ $registration_token->reference }}">
                        <input id="email" type="email" class="form-control" name="email" value="{{ $registration_token->email }}" readonly>
                        @error('reference')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    @else
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                        <div class="form-text">We will send you a link to confirm this address.</div>
                    @endif

                    @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" minlength="8" aria-describedby="password-help">
                    <div class="form-text" id="password-help">At least 8 characters.</div>
                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password-confirm" class="form-label">Confirm password</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                </div>

                @if(config('nina.registration.captcha') && empty($registration_token) && !app()->isLocal())
                    <div class="mb-3">
                        {!! NoCaptcha::display() !!}
                        @error('g-recaptcha-response')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                @endif

                @if(Route::has('legal.terms'))
                <p class="form-text">By creating an account, you agree to our <a href="{{ route('legal.terms') }}">terms of use</a> and <a href="{{ route('legal.copyright') }}">copyright policy</a>. Our <a href="{{ route('legal.privacy') }}">privacy policy</a> explains how we use your data.</p>
                @endif

                <button type="submit" class="btn btn-primary w-100">Create account</button>

            {!! Form::close() !!}

            <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>

        </div>
    </div>
</div>

@endsection
