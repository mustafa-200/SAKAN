<!-- الشريط الجانبي -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('assets/img/sakani-logo-white.png') }}" alt="سكني" class="brand-image sk-logo">
        <span class="brand-text"><small>لوحة التحكم</small></span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            @auth
                {{-- صورة المستخدم لو رفع واحدة، وغير كده أول حرف من اسمه --}}
                <x-user-avatar :user="Auth::user()" :size="38" />
                <div class="info">
                    <a href="{{ route('profile.edit') }}" class="d-block">{{ Auth::user()->name }}</a>
                    <span>{{ ['admin' => 'مدير النظام', 'editor' => 'محرر', 'user' => 'مستخدم'][Auth::user()->role] ?? 'حساب الإدارة' }}</span>
                </div>
            @else
                <span class="sk-avatar" aria-hidden="true">؟</span>
                <div class="info"><span>زائر</span></div>
            @endauth
        </div>

        <nav class="mt-2" aria-label="أقسام لوحة التحكم">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                        <i class="nav-icon fas fa-tachometer-alt" aria-hidden="true"></i>
                        <p>نظرة عامة</p>
                    </a>
                </li>

                <li class="sk-nav-label" aria-hidden="true">المحتوى</li>
                <li class="nav-item">
                    {{-- اسم قائمة العقارات properties وصفحاتها dashboard.properties.*،
                         فكان التمييز يضيع في الإضافة والتعديل --}}
                    <a href="{{ route('properties') }}"
                        class="nav-link {{ request()->routeIs('properties', 'dashboard.properties.*', 'dashboard.property.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home" aria-hidden="true"></i>
                        <p>الشقق والعقارات</p>
                    </a>
                </li>
                @if (Route::has('dashboard.booking-requests.index'))
                    @php
                        // عدّاد الطلبات الجديدة؛ أي غياب للجدول أو النموذج
                        // يخفي الرقم بس، وما يكسرش الشريط الجانبي كله.
                        $newBookingRequests = 0;
                        try {
                            if (class_exists(\App\Models\BookingRequest::class)) {
                                $newBookingRequests = \App\Models\BookingRequest::where('status', 'new')->count();
                            }
                        } catch (\Throwable $e) {
                            $newBookingRequests = 0;
                        }
                    @endphp
                    <li class="nav-item">
                        <a href="{{ route('dashboard.booking-requests.index') }}"
                            class="nav-link {{ request()->routeIs('dashboard.booking-requests.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar-check" aria-hidden="true"></i>
                            <p>
                                طلبات الحجز
                                @if ($newBookingRequests > 0)
                                    <span class="sk-nav-count" aria-label="{{ $newBookingRequests }} طلب جديد">{{ $newBookingRequests }}</span>
                                @endif
                            </p>
                        </a>
                    </li>
                @endif
                <li class="nav-item">
                    <a href="{{ route('services.index') }}"
                        class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-briefcase" aria-hidden="true"></i>
                        <p>خدمات المدينة</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('places.index') }}"
                        class="nav-link {{ request()->routeIs('places.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-map-marker-alt" aria-hidden="true"></i>
                        <p>الأماكن</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('owners.index') }}"
                        class="nav-link {{ request()->routeIs('owners.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-tie" aria-hidden="true"></i>
                        <p>المالكون</p>
                    </a>
                </li>

                <li class="nav-item">
                    @php
                        // عدّاد البلاغات الجديدة، وغيابه ما يكسرش الشريط
                        $newReports = 0;
                        try {
                            $newReports = \App\Models\ContentReport::where('status', 'new')->count();
                        } catch (\Throwable $e) {
                            $newReports = 0;
                        }
                    @endphp
                    <a href="{{ route('dashboard.reports.index') }}"
                        class="nav-link {{ request()->routeIs('dashboard.reports.*', 'dashboard.moderation.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-flag" aria-hidden="true"></i>
                        <p>
                            البلاغات والمراجعة
                            @if ($newReports > 0)
                                <span class="sk-nav-count" aria-label="{{ $newReports }} بلاغ جديد">{{ $newReports }}</span>
                            @endif
                        </p>
                    </a>
                </li>

                <li class="sk-nav-label" aria-hidden="true">الدخل</li>
                <li class="nav-item">
                    <a href="{{ route('dashboard.revenue') }}"
                        class="nav-link {{ request()->routeIs('dashboard.revenue') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-chart-line" aria-hidden="true"></i>
                        <p>الإعلانات والأرباح</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dashboard.ads.index') }}"
                        class="nav-link {{ request()->routeIs('dashboard.ads.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-bullhorn" aria-hidden="true"></i>
                        <p>الإعلانات</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dashboard.providers.index') }}"
                        class="nav-link {{ request()->routeIs('dashboard.providers.*', 'dashboard.service-requests.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tools" aria-hidden="true"></i>
                        <p>مقدمو الخدمة</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dashboard.inspections.index') }}"
                        class="nav-link {{ request()->routeIs('dashboard.inspections.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-clipboard-check" aria-hidden="true"></i>
                        <p>المعاينات الموثقة</p>
                    </a>
                </li>

                <li class="sk-nav-label" aria-hidden="true">الإدارة</li>
                <li class="nav-item">
                    <a href="{{ route('users.index') }}"
                        class="nav-link {{ request()->routeIs('users.*', 'user.create') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users" aria-hidden="true"></i>
                        <p>المستخدمون</p>
                    </a>
                </li>
                <li class="nav-item">
                    {{-- كان التمييز يبحث عن contact-requests.* وهو اسم غير موجود أصلًا --}}
                    <a href="{{ route('contact') }}"
                        class="nav-link {{ request()->routeIs('contact', 'contact.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-envelope" aria-hidden="true"></i>
                        <p>طلبات التواصل</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dashboard.settings.edit') }}"
                        class="nav-link {{ request()->routeIs('dashboard.settings.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-cog" aria-hidden="true"></i>
                        <p>إعدادات الموقع</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('profile.edit') }}"
                        class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-cog" aria-hidden="true"></i>
                        <p>حسابي</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('theme.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-globe" aria-hidden="true"></i>
                        <p>عرض الموقع</p>
                    </a>
                </li>
            </ul>

            @auth
                <div class="sk-logout mt-4">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn"
                            onclick="return confirm('هل أنت متأكد من تسجيل الخروج؟')">
                            <i class="fas fa-sign-out-alt" aria-hidden="true"></i> تسجيل خروج
                        </button>
                    </form>
                </div>
            @endauth
        </nav>
    </div>
</aside>
