@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.product-option-type.create', 'Add New', [], ['title' => 'Click to create new option type', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal-wide']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="product-option-type-list" data-url="{{ route('admin.product-option-type.list') }}">

                @include('nina::admin.product-option-type.list')

            </div>

        </div>

    </div>

@endsection