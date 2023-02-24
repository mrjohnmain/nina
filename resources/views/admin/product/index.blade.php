@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.product.create', 'Add New', [], ['title' => 'Click to create new product', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal-wide']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="product-list">

                @include('nina::admin.product.list')

            </div>

            <div class="text-right mt-3">


            </div>

        </div>

    </div>

@endsection