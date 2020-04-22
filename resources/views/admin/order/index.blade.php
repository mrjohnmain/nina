@extends('nina::layouts.admin')

@section('sidebar-content')

    <p>{!! \MrJohnMain\Nina\Library\Util::sidebar('order') !!}</p>

@endsection

@section('content')

    <div class="card">
        <div class="card-header">{{ $title }}</div>

        <div class="card-body">
    
            <div class="order-list" data-url="{{ route('admin.order.list') }}">

                @include('nina::admin.order.list')

            </div>

        </div>

    </div>

@endsection
