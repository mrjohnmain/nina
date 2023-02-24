@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.page.create', 'Add New', [], ['title' => 'Click to create new page', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal-wide']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="page-list" data-url="{{ route('admin.page.list') }}">

                @include('nina::admin.page.list')

            </div>

        </div>

    </div>

@endsection