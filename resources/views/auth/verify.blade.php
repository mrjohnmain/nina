@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app', ['body_class' => 'auth'])

@section('content')

<div class="container auth-page verify-page">
    <div class="card">
        <div class="card-header"><h1>Confirm your email address</h1></div>

        <div class="card-body">

            @if(session('resent'))
                <div class="alert alert-success" role="alert">A new link has been sent to your email address.</div>
            @endif

            <p>We have sent a confirmation link to <strong>{{ auth()->user()->email }}</strong>. Follow it to get started.</p>

            <p>If it has not arrived, check your spam folder or ask for another one.</p>

            {!! Form::open(['route' => 'verification.resend', 'method' => 'POST']) !!}
                <button type="submit" class="btn btn-primary w-100">Send another link</button>
            {!! Form::close() !!}

        </div>
    </div>
</div>

@endsection
