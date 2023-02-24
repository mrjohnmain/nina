@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">

        <li>{!! link_to_route('admin.category.create', 'Add New', [], ['title' => 'Click to create new category', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

        <li>{!! link_to_route('admin.category.resync', 'Resync', [], ['title' => 'Resync category hierarchies', 'class' => 'btn btn-md btn-secondary ajax-link']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="category-list" data-url="{{ route('admin.category.list') }}">

                @include('nina::admin.category.list')

            </div>

        </div>

    </div>

@endsection