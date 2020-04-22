@extends('nina::layouts.admin')

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        <li>{!! link_to_route('admin.faq.create', 'Add New', [], ['title' => 'Click to create new FAQ', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}</li>

    </ul>

@endsection

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="faq-list" data-url="{{ route('admin.faq.list') }}">

                @include('nina::admin.faq.list')

            </div>

            <div class="text-right margin-top">


            </div>

        </div>

    </div>

@endsection