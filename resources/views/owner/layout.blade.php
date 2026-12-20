<!DOCTYPE html>
<html lang="ar" dir="rtl">
@include('Dashboard.layout.head')

{{-- صفحة المالك لوحدها، مش لوحة التحكم: شريط واحد فوق فيه حاجته هو بس،
     من غير شريط جانبي ولا أي رابط إدارة. التنسيقات والسكربتات نفسها
     عشان الهوية والنماذج ومعاينة الصور يفضلوا واحد في المشروع كله. --}}
<body class="sakani-admin sakani-owner">

    <header class="sk-owner-bar">
        <div class="sk-owner-bar__in">
            <a href="{{ route('owner.properties.index') }}" class="sk-owner-brand">
                <img class="sk-logo" src="{{ asset('assets/img/sakani-logo.png') }}" alt="سكني">
                <span class="sk-brand-sub">صفحة المالك</span>
            </a>

            <nav class="sk-owner-nav" aria-label="صفحات المالك">
                <a href="{{ route('owner.properties.index') }}"
                    class="{{ request()->routeIs('owner.properties.index', 'owner.properties.edit') ? 'is-active' : '' }}"
                    @if (request()->routeIs('owner.properties.index')) aria-current="page" @endif>
                    <i class="fas fa-home" aria-hidden="true"></i> شققي
                </a>
                <a href="{{ route('owner.properties.create') }}"
                    class="{{ request()->routeIs('owner.properties.create') ? 'is-active' : '' }}"
                    @if (request()->routeIs('owner.properties.create')) aria-current="page" @endif>
                    <i class="fas fa-plus-circle" aria-hidden="true"></i> إضافة شقة
                </a>
                <a href="{{ route('owner.requests.index') }}"
                    class="{{ request()->routeIs('owner.requests.*') ? 'is-active' : '' }}"
                    @if (request()->routeIs('owner.requests.index')) aria-current="page" @endif>
                    <i class="fas fa-calendar-check" aria-hidden="true"></i> طلبات الحجز
                </a>
                <a href="{{ route('theme.index') }}">
                    <i class="fas fa-globe" aria-hidden="true"></i> الموقع
                </a>
            </nav>

            @auth
                <div class="sk-owner-account">
                    <x-user-avatar :user="Auth::user()" :size="32" />
                    <span class="sk-owner-account__name">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">تسجيل خروج</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="sk-owner-main">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible sk-flash" role="status">
                <button type="button" class="close" data-dismiss="alert" aria-label="إغلاق الرسالة"><span aria-hidden="true">×</span></button>
                <i class="fas fa-check-circle" aria-hidden="true"></i> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible sk-flash" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="إغلاق الرسالة"><span aria-hidden="true">×</span></button>
                <i class="fas fa-exclamation-circle" aria-hidden="true"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    @include('Dashboard.layout.scripts')
</body>

</html>
