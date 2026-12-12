{{-- NINA's layout around a page the site has added in nina.json --}}
@extends('nina::layouts.admin')

@section('content')

    @include($page_view, $page_data)

@endsection
