@extends('layouts.admin')

@section('content')

    <div id="dashboard"></div>

@endsection

@section('sidebar-content')

    {!! nl2br(htmlentities(\App\Text::textFromReference('admin'))) !!}

@endsection
