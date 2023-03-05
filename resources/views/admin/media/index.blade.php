@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.media.create', 'Add New', [], ['title' => 'Click to create new media', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal-wide']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="media-list">

                @include('nina::admin.media.list')

            </div>

            <div class="text-right mt-3">


            </div>

        </div>

    </div>

@endsection