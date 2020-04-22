@extends('nina::layouts.admin')

@section('sidebar-content')

    <p>{!! \MrJohnMain\Nina\Library\Util::sidebar('payment') !!}</p>

@endsection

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
