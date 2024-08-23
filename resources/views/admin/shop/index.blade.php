@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.shop.create', 'Add New', [], ['title' => 'Click to create new shop', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-bs-toggle' => 'modal', 'data-wide' => 'true']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="shop-list" data-url="{{ route('admin.shop.list') }}">

                @include('nina::admin.shop.list')

            </div>

        </div>

    </div>

@endsection
