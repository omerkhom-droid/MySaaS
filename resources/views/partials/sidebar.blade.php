<aside class="admin-sidebar">

    <div class="brand">
        <i class="bi bi-grid-1x2-fill ms-2"></i>
        Admin Core
    </div>

    <ul class="nav flex-column mt-3">

        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 ms-2"></i>
                لوحة التحكم
            </a>
        </li>

        <li class="nav-item mt-2">

            <a class="menu-toggle" href="#usersMenu" data-bs-toggle="collapse">

                <i class="bi bi-people ms-2"></i>

                إدارة المستخدمين

                <i class="bi bi-chevron-down float-start"></i>

            </a>

            <div class="collapse show" id="usersMenu">
                @can('عرض المستخدمين')
                    <a href="{{ route('users.index') }}"
                       class="submenu {{ request()->routeIs('users.*') ? 'active' : '' }}">

                        المستخدمون

                    </a>
                @endcan
                <a href="{{ route('roles.index') }}"
                   class="submenu {{ request()->routeIs('roles.*') ? 'active' : '' }}">

                    الأدوار

                </a>

                <a href="{{ route('permissions.index') }}"
                   class="submenu {{ request()->routeIs('permissions.*') ? 'active' : '' }}">

                    الصلاحيات

                </a>

            </div>

        </li>

        <li class="nav-item mt-2">

            <a class="menu-toggle" href="#adminMenu" data-bs-toggle="collapse">

                <i class="bi bi-building ms-2"></i>

                الإدارة

                <i class="bi bi-chevron-down float-start"></i>

            </a>

            <div class="collapse" id="adminMenu">

                <a href="{{ route('subscriptions.index') }}"
                   class="nav-link {{ request()->routeIs('subscriptions.*') ? 'active' : '' }}">

                    <i class="bi bi-award"></i>

                    <span>الاشتراكات</span>

                </a>
            
                <a href="{{ route('companies.index') }}"
                   class="nav-link submenu {{ request()->routeIs('companies.*') ? 'active' : '' }}">

                    <i class="bi bi-buildings"></i>

                    <span>الشركات</span>

                </a>
            
                <a href="{{ route('branches.index') }}"
                   class="nav-link submenu {{ request()->routeIs('branches.*') ? 'active' : '' }}">

                    <i class="bi bi-buildings"></i>

                    <span>الفروع</span>

                </a>

            </div>

        </li>

        <li class="nav-item mt-2">

            <a href="#">

                <i class="bi bi-gear ms-2"></i>

                الإعدادات

            </a>

        </li>

        <li class="nav-item">

            <a href="#">

                <i class="bi bi-clock-history ms-2"></i>

                سجل العمليات

            </a>

        </li>

    </ul>

</aside>