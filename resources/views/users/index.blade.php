@extends('layouts.admin')

@section('title','المستخدمون')

@section('page-title','إدارة المستخدمين')

@section('breadcrumb','المستخدمون')

@section('content')

<div class="page-card">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="mb-0">
            إدارة المستخدمين
        </h4>

        <button class="btn btn-primary" id="addUser">

            <i class="bi bi-plus-circle"></i>

            إضافة مستخدم

        </button>

    </div>

    <table class="table table-bordered table-striped align-middle"
           id="usersTable"
           width="100%">

        <thead>

        <tr>

            <th width="60">#</th>

            <th>الاسم</th>

            <th>البريد الإلكتروني</th>

            <th>الشركة</th>

            <th>الفرع</th>

            <th>الدور</th>

            <th>الحالة</th>

            <th width="170">العمليات</th>

        </tr>

        </thead>

    </table>

</div>

@include('users.modal')

@endsection

@push('scripts')

@include('users.script')

@endpush