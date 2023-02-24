@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.text.create', 'Add New', [], ['title' => 'Click to create new site text', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal-wide']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="text-list" data-url="{{ route('admin.text.list') }}">

                @include('nina::admin.text.list')

            </div>

        </div>

    </div>

@endsection
