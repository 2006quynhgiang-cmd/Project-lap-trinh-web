@extends('crm::layouts.app')

@section('crm-content')
    @include('crm::partials.toolbar')

    <section class="crm-preview">
        <h1>CRM Workspace</h1>
        <p>Xin chào, {{ auth()->user()->name }}!</p>
        <p data-view-label aria-live="polite">Kanban · All</p>
        <p>Bản xem trước giao diện. Các chức năng nghiệp vụ và tìm kiếm chưa kết nối dữ liệu.</p>
        <a href="{{ route('modules.crm.examples.index') }}">Mở bài thực hành CRM</a>
    </section>
@endsection
