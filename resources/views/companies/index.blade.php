@extends('layouts.admin')

@section('title','الشركات')

@section('page-title','إدارة الشركات')

@section('breadcrumb','الشركات')

@section('content')

<div class="page-card">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="mb-0">
            إدارة الشركات
        </h4>

        <button class="btn btn-primary" id="addCompany">

            <i class="bi bi-plus-circle"></i>

            إضافة شركة

        </button>

    </div>

    <table class="table table-bordered table-striped align-middle"
           id="companiesTable"
           width="100%">

        <thead>

            <tr>

                <th width="60">#</th>

                <th>اسم الشركة</th>

                <th width="160">الاشتراك</th>

                <th width="120">كود الشركة</th>

                <th width="150">السجل التجاري</th>

                <th width="150">الرقم الضريبي</th>

                <th width="140">الجوال</th>

                <th width="100">الحالة</th>

                <th width="180">العمليات</th>

            </tr>

        </thead>

    </table>

</div>

@include('companies.modal')

@endsection

@push('scripts')

@include('companies.script')

@endpush