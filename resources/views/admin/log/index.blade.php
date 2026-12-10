@extends('nina::layouts.admin')

@section('content')

    <div class="card">

        <div class="card-header">{{ $title }}</div>

        <div class="card-body">

            <div>

                @include('nina::admin.log.small.access')

            </div>



        </div>

    </div>

@endsection
