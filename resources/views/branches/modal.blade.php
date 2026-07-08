<div class="modal fade" id="branchModal" tabindex="-1">

    <div class="modal-dialog modal-xl modal-dialog-scrollable">

        <div class="modal-content">

            <form id="branchForm">

                @csrf

                <input type="hidden" id="branch_id">

                <div class="modal-header">

                    <h5 class="modal-title" id="modalTitle">
                        إضافة فرع
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <ul class="nav nav-tabs mb-4">

                        <li class="nav-item">
                            <button type="button"
                                    class="nav-link active"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-basic">
                                البيانات الأساسية
                            </button>
                        </li>

                        <li class="nav-item">
                            <button type="button"
                                    class="nav-link"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-legal">
                                البيانات القانونية
                            </button>
                        </li>

                        <li class="nav-item">
                            <button type="button"
                                    class="nav-link"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-contact">
                                بيانات التواصل
                            </button>
                        </li>

                    </ul>

                    <div class="tab-content">

                        {{-- البيانات الأساسية --}}
                        <div class="tab-pane fade show active" id="tab-basic">

                            <div class="row">

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        الشركة
                                    </label>

                                    <select class="form-select"
                                            id="company_id"
                                            name="company_id">

                                        <option value="">
                                            اختر الشركة
                                        </option>

                                        @foreach($companies as $company)

                                            <option value="{{ $company->id }}">
                                                {{ $company->company_name_ar }}
                                            </option>

                                        @endforeach

                                    </select>

                                    <small class="text-danger" id="company_id_error"></small>

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        اسم الفرع عربي
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="branch_name_ar"
                                           name="branch_name_ar">

                                    <small class="text-danger" id="branch_name_ar_error"></small>

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        اسم الفرع إنجليزي
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="branch_name_en"
                                           name="branch_name_en">

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        كود الفرع
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="branch_code"
                                           name="branch_code">

                                    <small class="text-danger" id="branch_code_error"></small>

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        الفرع الرئيسي
                                    </label>

                                    <select class="form-select"
                                            id="is_main"
                                            name="is_main">

                                        <option value="0">لا</option>
                                        <option value="1">نعم</option>

                                    </select>

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        الحالة
                                    </label>

                                    <select class="form-select"
                                            id="is_active"
                                            name="is_active">

                                        <option value="1">نشط</option>
                                        <option value="0">غير نشط</option>

                                    </select>

                                </div>

                            </div>

                        </div>

                        {{-- البيانات القانونية --}}
                        <div class="tab-pane fade" id="tab-legal">

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        السجل التجاري
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="commercial_register"
                                           name="commercial_register">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        الرقم الضريبي
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="tax_number"
                                           name="tax_number">

                                </div>

                            </div>

                        </div>

                        {{-- بيانات التواصل --}}
                        <div class="tab-pane fade" id="tab-contact">

                            <div class="row">

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        الهاتف
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="phone">

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        الجوال
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="mobile">

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        البريد الإلكتروني
                                    </label>

                                    <input type="email"
                                           class="form-control"
                                           id="email">

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        الدولة
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="country">

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        المنطقة
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="state">

                                </div>

                                <div class="col-md-4 mb-3">

                                    <label class="form-label">
                                        المدينة
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="city">

                                </div>

                                <div class="col-md-12 mb-3">

                                    <label class="form-label">
                                        العنوان
                                    </label>

                                    <textarea class="form-control"
                                              id="address"
                                              rows="2"></textarea>

                                </div>

                            </div>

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