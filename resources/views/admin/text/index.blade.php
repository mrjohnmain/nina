@extends('layouts.admin')

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div class="text-list" data-url="{{ route('admin.text.list') }}">

                @include('admin.text.list')

            </div>

        </div>

    </div>

@endsection
