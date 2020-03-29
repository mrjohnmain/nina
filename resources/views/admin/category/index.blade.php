@extends('layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        {!! link_to_route('admin.category.create', 'Add New', [], ['title' => 'Click to create new category', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="category-list" data-url="{{ route('admin.category.list') }}">

                @include('admin.category.list')

            </div>

            <div class="text-right margin-top">


            </div>

        </div>

    </div>

@endsection