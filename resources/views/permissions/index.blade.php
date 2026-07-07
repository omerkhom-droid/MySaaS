@extends('layouts.admin')

@section('title','الصلاحيات')

@section('page-title','إدارة الصلاحيات')

@section('breadcrumb','الصلاحيات')

@section('content')

<div class="page-card">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="mb-0">
            إدارة الصلاحيات
        </h4>

        <button class="btn btn-primary" id="addPermission">
            <i class="bi bi-plus-circle"></i>
            إضافة صلاحية
        </button>

    </div>

    <table class="table table-bordered table-striped align-middle"
           id="permissionsTable"
           width="100%">

        <thead>

            <tr>

                <th width="60">#</th>

                <th width="180">المجموعة</th>

                <th>اسم الصلاحية</th>

                <th width="180">العمليات</th>

            </tr>

        </thead>

    </table>


</div>



<div class="modal fade" id="permissionModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form id="permissionForm">

                @csrf

                <input type="hidden" id="permission_id">

                <div class="modal-header">

                    <h5 class="modal-title" id="modalTitle">
                        إضافة صلاحية
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            المجموعة
                        </label>
                         <select name="group" id="group" class="form-select"> 
                             <option value="Users"> المستخدمين</option>
                             <option value="Permission">الصلاحيات </option>
                             <option value="Role">الادوار </option>
                         </select>

                        <small class="text-danger"
                               id="group_error"></small>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            اسم الصلاحية
                        </label>

                        <input type="text"
                               class="form-control"
                               id="name"
                               name="name"
                               placeholder="مثال: إضافة مستخدم">

                        <small class="text-danger"
                               id="name_error"></small>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        إلغاء
                    </button>

                    <button type="submit"
                            class="btn btn-primary"
                            id="savePermission">
                        حفظ
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

@push('scripts')

@include('permissions.script')

@endpush