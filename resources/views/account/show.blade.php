@extends(view()->exists('layouts.app') ? 'layouts.app' : 'nina::layouts.app')

@section('content')

<div class="container">
    <h1>{{ $title }}</h1>

    <p>{{ $account->name }}, {{ $account->email }}</p>

    @if($billing_available && $account->hasStripeId())
        {!! Form::open(['route' => 'billing.portal', 'method' => 'POST']) !!}
            <button type="submit" class="btn btn-secondary">Manage your subscription</button>
        {!! Form::close() !!}
    @endif

    <h2 class="h4 mt-4">Close your account</h2>

    {!! Form::open(['route' => 'account.destroy', 'method' => 'DELETE']) !!}
        <div class="mb-3">
            <label for="close-password" class="form-label">Your password</label>
            <input id="close-password" type="password" name="password" class="form-control" autocomplete="current-password" required>
            @error('password', 'close')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-danger">Close my account</button>
    {!! Form::close() !!}
</div>

@endsection
