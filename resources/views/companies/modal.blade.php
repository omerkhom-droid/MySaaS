<div class="modal fade" id="companyModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <form id="companyForm">
                @csrf

                <input type="hidden" id="company_id">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">إضافة شركة</h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <ul class="nav nav-tabs mb-4" role="tablist">

                        <li class="nav-item" role="presentation">
                            <button type="button"
                                    class="nav-link active"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-basic">
                                البيانات الأساسية
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button type="button"
                                    class="nav-link"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-legal">
                                البيانات القانونية
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button type="button"
                                    class="nav-link"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-contact">
                                بيانات التواصل
                            </button>
                        </li>

                        <li class="nav-item" role="presentation">
                            <button type="button"
                                    class="nav-link"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-settings">
                                الإعدادات
                            </button>
                        </li>

                    </ul>

                    <div class="tab-content">

                        {{-- البيانات الأساسية --}}
                        <div class="tab-pane fade show active" id="tab-basic">

                            <div class="row">

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">الاشتراك</label>

                                    <select class="form-select"
                                            id="subscription_id"
                                            name="subscription_id">

                                        <option value="">اختر الاشتراك</option>

                                        @foreach($subscriptions as $subscription)
                                            <option value="{{ $subscription->id }}">
                                                {{ $subscription->name }}
                                            </option>
                                        @endforeach

                                    </select>

                                    <small class="text-danger" id="subscription_id_error"></small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">اسم الشركة عربي</label>

                                    <input type="text"
                                           class="form-control"
                                           id="company_name_ar"
                                           name="company_name_ar">

                                    <small class="text-danger" id="company_name_ar_error"></small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">اسم الشركة إنجليزي</label>

                                    <input type="text"
                                           class="form-control"
                                           id="company_name_en"
                                           name="company_name_en">

                                    <small class="text-danger" id="company_name_en_error"></small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">كود الشركة</label>

                                    <input type="text"
                                           class="form-control"
                                           id="company_code"
                                           name="company_code">

                                    <small class="text-danger" id="company_code_error"></small>
                                </div>

                            </div>

                        </div>

                        {{-- البيانات القانونية --}}
                        <div class="tab-pane fade" id="tab-legal">

                            <div class="row">

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">السجل التجاري</label>

                                    <input type="text"
                                           class="form-control"
                                           id="commercial_register"
                                           name="commercial_register">

                                    <small class="text-danger" id="commercial_register_error"></small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">الرقم الضريبي</label>

                                    <input type="text"
                                           class="form-control"
                                           id="tax_number"
                                           name="tax_number">

                                    <small class="text-danger" id="tax_number_error"></small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">بداية الاشتراك</label>

                                    <input type="date"
                                           class="form-control"
                                           id="subscription_start"
                                           name="subscription_start">

                                    <small class="text-danger" id="subscription_start_error"></small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">نهاية الاشتراك</label>

                                    <input type="date"
                                           class="form-control"
                                           id="subscription_end"
                                           name="subscription_end">

                                    <small class="text-danger" id="subscription_end_error"></small>
                                </div>

                            </div>

                        </div>

                        {{-- بيانات التواصل --}}
                        <div class="tab-pane fade" id="tab-contact">

                            <div class="row">

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">الهاتف</label>

                                    <input type="text"
                                           class="form-control"
                                           id="phone"
                                           name="phone">

                                    <small class="text-danger" id="phone_error"></small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">الجوال</label>

                                    <input type="text"
                                           class="form-control"
                                           id="mobile"
                                           name="mobile">

                                    <small class="text-danger" id="mobile_error"></small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">البريد الإلكتروني</label>

                                    <input type="email"
                                           class="form-control"
                                           id="email"
                                           name="email">

                                    <small class="text-danger" id="email_error"></small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">الموقع الإلكتروني</label>

                                    <input type="text"
                                           class="form-control"
                                           id="website"
                                           name="website">

                                    <small class="text-danger" id="website_error"></small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">الدولة</label>

                                    <input type="text"
                                           class="form-control"
                                           id="country"
                                           name="country">

                                    <small class="text-danger" id="country_error"></small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">المنطقة</label>

                                    <input type="text"
                                           class="form-control"
                                           id="state"
                                           name="state">

                                    <small class="text-danger" id="state_error"></small>
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">المدينة</label>

                                    <input type="text"
                                           class="form-control"
                                           id="city"
                                           name="city">

                                    <small class="text-danger" id="city_error"></small>
                                </div>

                                <div class="col-md-8 mb-3">
                                    <label class="form-label">العنوان</label>

                                    <textarea class="form-control"
                                              rows="2"
                                              id="address"
                                              name="address"></textarea>

                                    <small class="text-danger" id="address_error"></small>
                                </div>

                            </div>

                        </div>

                        {{-- الإعدادات --}}
                        <div class="tab-pane fade" id="tab-settings">

                            <div class="row">

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">الحالة</label>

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

                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary"
                            data-bs-dismiss="modal"
                            type="button">
                        إلغاء
                    </button>

                    <button class="btn btn-primary"
                            type="submit">
                        حفظ
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>