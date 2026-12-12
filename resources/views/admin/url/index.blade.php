@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.url.create', 'Add New', [], ['title' => 'Click to create new short link', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-bs-toggle' => 'modal']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="url-list" data-url="{{ route('admin.url.list') }}">

                @include('nina::admin.url.list')

            </div>

            <div class="text-end mt-3">


            </div>

        </div>

    </div>

@endsection