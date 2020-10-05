@extends('nina::layouts.admin')

@section('content')

    <div class="card">
        <div class="card-header">{{ $title }}</div>

        <div class="card-body">
    
            <div class="payment-list" data-url="{{ route('admin.payment.list') }}">

                @include('nina::admin.payment.list')

            </div>

        </div>

    </div>

@endsection
