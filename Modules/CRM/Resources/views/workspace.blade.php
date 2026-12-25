@extends('crm::layouts.app')

@section('crm-content')

    <div style="padding: 30px;">

        <h1 style="font-size: 28px; font-weight: bold;">
            CRM Workspace
        </h1>

        <p style="margin-top: 15px;">
            Xin chào, {{ auth()->user()->name }}!
        </p>

        <p>
            Chào mừng bạn đến với phân hệ
            Quản lý quan hệ khách hàng.
        </p>

    </div>

@endsection