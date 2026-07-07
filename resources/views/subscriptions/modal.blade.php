<div class="modal fade" id="subscriptionModal" tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <form id="subscriptionForm">

                @csrf

                <input type="hidden" id="subscription_id">

                <div class="modal-header">

                    <h5 class="modal-title" id="modalTitle">
                        إضافة اشتراك
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                اسم الاشتراك
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="name"
                                   name="name">

                            <small class="text-danger" id="name_error"></small>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                نوع الاشتراك
                            </label>

                            <select class="form-select"
                                    id="type"
                                    name="type">

                                <option value="trial">تجربة (15 يوم)</option>
                                <option value="monthly">شهري</option>
                                <option value="quarterly">ربع سنوي</option>
                                <option value="half_yearly">نصف سنوي</option>
                                <option value="yearly">سنوي</option>
                                <option value="lifetime">مدى الحياة</option>

                            </select>

                            <small class="text-danger" id="type_error"></small>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                السعر
                            </label>

                            <input type="number"
                                   step="0.01"
                                   class="form-control"
                                   id="price"
                                   name="price">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                عدد الشركات
                            </label>

                            <input type="number"
                                   class="form-control"
                                   id="companies_count"
                                   name="companies_count"
                                   value="1">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                عدد الفروع
                            </label>

                            <input type="number"
                                   class="form-control"
                                   id="branches_count"
                                   name="branches_count"
                                   value="1">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                عدد المستخدمين
                            </label>

                            <input type="number"
                                   class="form-control"
                                   id="users_count"
                                   name="users_count"
                                   value="1">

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

                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                ملاحظات
                            </label>

                            <textarea class="form-control"
                                      rows="3"
                                      id="notes"
                                      name="notes"></textarea>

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