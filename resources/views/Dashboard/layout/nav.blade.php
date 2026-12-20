<!-- الشريط العلوي -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link sk-pushmenu" data-widget="pushmenu" href="#" role="button"
                aria-label="فتح أو طيّ القائمة الجانبية"><i class="fas fa-bars" aria-hidden="true"></i></a>
        </li>
        <li class="nav-item d-none d-md-inline-block">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">نظرة عامة</a>
        </li>
        <li class="nav-item d-none d-md-inline-block">
            <a href="{{ route('properties') }}"
                class="nav-link {{ request()->routeIs('properties', 'dashboard.properties.*') ? 'active' : '' }}">الشقق</a>
        </li>
        <li class="nav-item d-none d-md-inline-block">
            <a href="{{ route('contact') }}"
                class="nav-link {{ request()->routeIs('contact', 'contact.*') ? 'active' : '' }}">طلبات التواصل</a>
        </li>
    </ul>

    {{-- حُذف مربع بحث القالب: لم يكن له action ولا اسم حقل، فكان يعيد تحميل
         الصفحة فقط. البحث الحقيقي الآن فوق كل جدول. وحُذف زر اللوحة الجانبية
         الفارغة وقوائم الرسائل والإشعارات الوهمية المعلّقة من الديمو. --}}
    <ul class="navbar-nav sk-top-end">
        <li class="nav-item">
            <a href="{{ route('theme.index') }}" class="nav-link">
                <i class="fas fa-external-link-alt" aria-hidden="true"></i> <span class="d-none d-sm-inline">الموقع</span>
            </a>
        </li>
        @auth
            <li class="nav-item">
                <a href="{{ route('profile.edit') }}" class="nav-link">
                    <i class="far fa-user-circle" aria-hidden="true"></i>
                    <span class="sk-top-name">{{ Auth::user()->name }}</span>
                </a>
            </li>
        @endauth
    </ul>
</nav>
