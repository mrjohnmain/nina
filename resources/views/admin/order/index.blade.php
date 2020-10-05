@extends('nina::layouts.admin')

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
