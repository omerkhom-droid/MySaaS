<div class="modal fade" id="userModal" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="userForm">

                @csrf

                <input type="hidden" id="user_id">

                <div class="modal-header">

                    <h5 class="modal-title" id="modalTitle">
                        إضافة مستخدم
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                الشركة
                            </label>

                            <select class="form-select"
                                    id="company_id"
                                    name="company_id">

                                <option value="">اختر الشركة</option>

                                @foreach($companies as $company)

                                    <option value="{{ $company->id }}">
                                        {{ $company->company_name_ar }}
                                    </option>

                                @endforeach

                            </select>

                            <small class="text-danger" id="company_id_error"></small>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                الفرع
                            </label>

                            <select class="form-select"
                                    id="branch_id"
                                    name="branch_id">

                                <option value="">اختر الفرع</option>

                            </select>

                            <small class="text-danger" id="branch_id_error"></small>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                الاسم
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="name"
                                   name="name">

                            <small class="text-danger" id="name_error"></small>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                البريد الإلكتروني
                            </label>

                            <input type="email"
                                   class="form-control"
                                   id="email"
                                   name="email">

                            <small class="text-danger" id="email_error"></small>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                كلمة المرور
                            </label>

                            <input type="password"
                                   class="form-control"
                                   id="password"
                                   name="password">

                            <small class="text-danger" id="password_error"></small>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                تأكيد كلمة المرور
                            </label>

                            <input type="password"
                                   class="form-control"
                                   id="password_confirmation"
                                   name="password_confirmation">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                الدور
                            </label>

                            <select class="form-select"
                                    id="role"
                                    name="role">

                                <option value="">اختر الدور</option>

                                @foreach($roles as $role)

                                    <option value="{{ $role->name }}">
                                        {{ $role->name }}
                                    </option>

                                @endforeach

                            </select>

                            <small class="text-danger" id="role_error"></small>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                الحالة
                            </label>

                            <select class="form-select"
                                    id="is_active"
                                    name="is_active">

                                <option value="1">نشط</option>
                                <option value="0">غير نشط</option>

                            </select>

                            <small class="text-danger" id="is_active_error"></small>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        إلغاء

                    </button>

                    <button type="submit"
                            class="btn btn-primary">

                        حفظ

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>