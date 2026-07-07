<header class="admin-header">

    <div>
        <h5 class="mb-0">@yield('page-title','لوحة التحكم')</h5>
        <small class="text-muted">
            @yield('breadcrumb','الرئيسية')
        </small>
    </div>

    <div class="d-flex align-items-center gap-3">

        <!-- مكان شعار الشركة -->
        <div class="logo-placeholder">
            شعار الشركة
        </div>

        <!-- الإشعارات -->
        <button class="btn btn-light position-relative">
            <i class="bi bi-bell fs-5"></i>

            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                0
            </span>
        </button>

        <!-- المستخدم -->
        <div class="dropdown">

            <button class="btn btn-light dropdown-toggle"
                    data-bs-toggle="dropdown">

                <i class="bi bi-person-circle"></i>

                {{ auth()->user()->name }}

            </button>

            <ul class="dropdown-menu dropdown-menu-end">

                <li>
                    <a class="dropdown-item"
                       href="{{ route('profile.edit') }}">

                        <i class="bi bi-person me-2"></i>

                        الملف الشخصي

                    </a>
                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>

                <li>

                    <form method="POST"
                          action="{{ route('logout') }}">

                        @csrf

                        <button class="dropdown-item text-danger">

                            <i class="bi bi-box-arrow-right me-2"></i>

                            تسجيل الخروج

                        </button>

                    </form>

                </li>

            </ul>

        </div>

    </div>

</header>