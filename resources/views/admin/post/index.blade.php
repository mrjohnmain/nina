@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.post.create', 'Add New', [], ['title' => 'Click to create new post', 'class' => 'btn btn-md btn-primary']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="post-list" data-url="{{ route('admin.post.list') }}">

                @include('nina::admin.post.list')

            </div>

        </div>

    </div>

@endsection