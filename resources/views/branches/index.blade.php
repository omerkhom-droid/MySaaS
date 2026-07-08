@extends('layouts.admin')

@section('title','الفروع')

@section('page-title','إدارة الفروع')

@section('breadcrumb','الفروع')

@section('content')

<div class="page-card">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="mb-0">
            إدارة الفروع
        </h4>

        <button class="btn btn-primary" id="addBranch">

            <i class="bi bi-plus-circle"></i>

            إضافة فرع

        </button>

    </div>

    <table class="table table-bordered table-striped align-middle"
           id="branchesTable"
           width="100%">

        <thead>

        <tr>

            <th width="60">#</th>

            <th>الشركة</th>

            <th>اسم الفرع</th>

            <th>الكود</th>

            <th>الجوال</th>

            <th>الرئيسي</th>

            <th>الحالة</th>

            <th width="170">العمليات</th>

        </tr>

        </thead>

    </table>

</div>

@include('branches.modal')

@endsection

@push('scripts')

@include('branches.script')

@endpush