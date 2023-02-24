@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.article.create', 'Add New', [], ['title' => 'Click to create new article', 'class' => 'btn btn-md btn-primary modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal-wide']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="article-list" data-url="{{ route('admin.article.list') }}">

                @include('nina::admin.article.list')

            </div>

        </div>

    </div>

@endsection