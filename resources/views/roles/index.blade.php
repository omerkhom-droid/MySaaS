@extends('layouts.admin')

@section('title','الأدوار')

@section('page-title','إدارة الأدوار')

@section('breadcrumb','الأدوار')

@section('content')

<div class="page-card">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="mb-0">إدارة الأدوار</h4>

        <button class="btn btn-primary" id="addRole">

            <i class="bi bi-plus-circle"></i>

            إضافة دور

        </button>

    </div>

    <table class="table table-bordered table-striped align-middle"
           id="rolesTable"
           width="100%">

        <thead>

            <tr>

                <th width="60">#</th>

                <th>اسم الدور</th>

                <th width="150">عدد الصلاحيات</th>

                <th width="180">العمليات</th>

            </tr>

        </thead>

    </table>

</div>

<div class="modal fade" id="roleModal" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="roleForm">

                @csrf

                <input type="hidden" id="role_id">

                <div class="modal-header">

                    <h5 class="modal-title" id="roleModalTitle">
                        إضافة دور
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            اسم الدور
                        </label>

                        <input type="text"
                               class="form-control"
                               id="role_name"
                               name="name">

                        <small class="text-danger"
                               id="role_name_error"></small>

                    </div>

                    <hr>

                    <h6 class="mb-3">
                        الصلاحيات
                    </h6>

                    @php
                        $groups = $permissions->groupBy(function($permission) {
                            return $permission->group ?: 'عام';
                        });
                    @endphp

                    <div class="accordion" id="permissionsAccordion">

                        @foreach($groups as $group => $items)

                            @php
                                $groupId = 'group_' . md5($group);
                            @endphp

                            <div class="accordion-item mb-2">

                                <h2 class="accordion-header" id="heading{{ $groupId }}">

                                    <button class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapse{{ $groupId }}">

                                        <div class="d-flex justify-content-between w-100 align-items-center">

                                            <span>
                                                {{ $group }}
                                                <span class="badge bg-secondary">
                                                    {{ $items->count() }}
                                                </span>
                                            </span>

                                        </div>

                                    </button>

                                </h2>

                                <div id="collapse{{ $groupId }}"
                                     class="accordion-collapse collapse"
                                     data-bs-parent="#permissionsAccordion">

                                    <div class="accordion-body">

                                        <div class="mb-3">

                                            <label class="form-check">

                                                <input type="checkbox"
                                                       class="form-check-input select-group"
                                                       data-group="{{ $groupId }}">

                                                <span class="form-check-label fw-bold">
                                                    تحديد الكل
                                                </span>

                                            </label>

                                        </div>

                                        <div class="row">

                                            @foreach($items as $permission)

                                                <div class="col-md-6 mb-2">

                                                    <label class="form-check">

                                                        <input
                                                            class="form-check-input permission-item group-{{ $groupId }}"
                                                            type="checkbox"
                                                            name="permissions[]"
                                                            value="{{ $permission->name }}"
                                                            id="permission{{ $permission->id }}">

                                                        <span class="form-check-label">
                                                            {{ $permission->name }}
                                                        </span>

                                                    </label>

                                                </div>

                                            @endforeach

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-primary"
                            id="saveRole">

                        حفظ

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


@endsection

@push('scripts')

@include('roles.script')

@endpush