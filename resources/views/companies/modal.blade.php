<div class="modal fade" id="companyModal" tabindex="-1">

    <div class="modal-dialog modal-xl modal-dialog-scrollable">

        <div class="modal-content">

            <form id="companyForm">

                @csrf

                <input type="hidden" id="company_id">

                <div class="modal-header">

                    <h5 class="modal-title" id="modalTitle">
                        إضافة شركة
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <ul class="nav nav-tabs mb-4">

                        <li class="nav-item">
                            <button class="nav-link active"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-basic">
                                البيانات الأساسية
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-contact">
                                بيانات التواصل
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-subscription">
                                الاشتراك
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link"
                                    data-bs-toggle="tab"
                                    data-bs-target="#tab-other">
                                أخرى
                            </button>
                        </li>

                    </ul>

                    <div class="tab-content">

                        <div class="tab-pane fade show active"
                             id="tab-basic">

                            <!-- البيانات الأساسية -->

                        </div>

                        <div class="tab-pane fade"
                             id="tab-contact">

                            <!-- التواصل -->

                        </div>

                        <div class="tab-pane fade"
                             id="tab-subscription">

                            <!-- الاشتراك -->

                        </div>

                        <div class="tab-pane fade"
                             id="tab-other">

                            <!-- أخرى -->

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