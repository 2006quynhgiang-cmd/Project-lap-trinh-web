@extends('layout')

@section('title', 'CRM - ERP.Core')

@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('modules/crm/css/style.css') }}">

    <div class="crm-wrapper">
        @include('crm::partials.nav')
        <p class="crm-feedback" role="status" hidden></p>
        @yield('crm-content')
    </div>

    <script defer src="{{ asset('modules/crm/js/scripts.js') }}"></script>
@endsection
