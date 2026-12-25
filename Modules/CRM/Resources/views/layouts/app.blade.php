@extends('layout')

@section('title', 'CRM - ERP.Core')

@section('content')

    @include('crm::partials.nav')

    <div class="crm-content">

        @yield('crm-content')

    </div>

@endsection