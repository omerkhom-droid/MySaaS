@extends('layouts.admin')

@section('title','لوحة التحكم')

@section('page-title','لوحة التحكم')

@section('breadcrumb','الرئيسية')

@section('content')

<div class="row">

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="stat-card">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        المستخدمون
                    </small>

                    <h2 class="mt-2">
                        {{ \App\Models\User::count() }}
                    </h2>

                </div>

                <i class="bi bi-people-fill fs-1 text-primary"></i>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="stat-card">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        الأدوار
                    </small>

                    <h2 class="mt-2">
                        {{ \Spatie\Permission\Models\Role::count() }}
                    </h2>

                </div>

                <i class="bi bi-shield-lock-fill fs-1 text-success"></i>

            </div>

        </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <div class="stat-card">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <small class="text-muted">
                        الصلاحيات
                    </small>

                    <h2 class="mt-2">
                        {{ \Spatie\Permission\Models\Permission::count() }}
                    </h2>

                </div>

                <i class="bi bi-key-fill fs-1 text-warning"></i>

            </div>

        </div>

    </div>

</div>

<div class="page-card">

    <h4>مرحباً بك</h4>

    <p class="text-muted mb-0">

        قالب إدارة احترافي مبني على Laravel + Bootstrap + Ajax + DataTables.

    </p>

</div>

@endsection