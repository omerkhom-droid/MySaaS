@extends('layouts.admin')

@section('title','الاشتراكات')

@section('page-title','إدارة الاشتراكات')

@section('breadcrumb','الاشتراكات')

@section('content')

<div class="page-card">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="mb-0">
            إدارة الاشتراكات
        </h4>

        <button class="btn btn-primary" id="addSubscription">

            <i class="bi bi-plus-circle"></i>

            إضافة اشتراك

        </button>

    </div>

    <table class="table table-bordered table-striped align-middle"
           id="subscriptionsTable"
           width="100%">

        <thead>

            <tr>

                <th width="60">#</th>

                <th>اسم الاشتراك</th>

                <th width="120">النوع</th>

                <th width="100">السعر</th>

                <th width="90">المدة</th>

                <th width="90">الشركات</th>

                <th width="90">الفروع</th>

                <th width="100">المستخدمون</th>

                <th width="100">الحالة</th>

                <th width="180">العمليات</th>

            </tr>

        </thead>

    </table>

</div>

@include('subscriptions.modal')

@endsection

@push('scripts')

@include('subscriptions.script')

@endpush