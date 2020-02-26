@extends('layouts.admin')

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="faq-list" data-url="{{ route('admin.faq.list') }}">

                @include('admin.faq.list')

            </div>

            <div class="text-right margin-top">


            </div>

        </div>

    </div>

@endsection

@section('sidebar-actions')

    <ul class="list-unstyled">
        
        {!! link_to_route('admin.faq.create', 'Add New', [], ['title' => 'Click to create new FAQ', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}

    </ul>

@endsection