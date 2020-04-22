@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        {!! link_to_route('admin.product.create', 'Add New', [], ['title' => 'Click to create new product', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal-wide']) !!}

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="product-list" data-url="{{ route('admin.product.list') }}">

                @include('nina::admin.product.list')

            </div>

            <div class="text-right margin-top">


            </div>

        </div>

    </div>

@endsection