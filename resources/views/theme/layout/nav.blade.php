<header class="sk-header">
    <nav class="sk-wrap sk-nav" aria-label="التنقل الرئيسي">
        <a class="sk-brand" href="{{ route('theme.index') }}">
            <img class="sk-logo" src="{{ asset('assets/img/sakani-logo.png') }}" alt="سكني" width="93" height="45">
            <span class="sk-brand-sub">سكن طلاب بني سويف</span>
        </a>
        <button class="sk-burger" type="button" data-sk-burger aria-expanded="false" aria-controls="sk-nav-panel" aria-label="فتح قائمة التنقل">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>
        <div class="sk-nav-panel" id="sk-nav-panel">
            <ul class="sk-links">
                <li><a href="{{ route('theme.index') }}" @class(['active' => request()->routeIs('theme.index')]) @if(request()->routeIs('theme.index')) aria-current="page" @endif>الرئيسية</a></li>
                <li><a href="{{ route('theme.properties') }}" @class(['active' => request()->routeIs('theme.properties', 'theme.Property-details')]) @if(request()->routeIs('theme.properties')) aria-current="page" @endif>السكن المتاح</a></li>
                <li><a href="{{ route('beds.index') }}" @class(['active' => request()->routeIs('beds.*')])>سرير فاضي</a></li>
                <li><a href="{{ route('short-stays.index') }}" @class(['active' => request()->routeIs('short-stays.*')])>ليالي الامتحانات</a></li>
                <li><a href="{{ route('theme.services') }}" @class(['active' => request()->routeIs('theme.services', 'theme.service-details')]) @if(request()->routeIs('theme.services')) aria-current="page" @endif>خدمات المدينة</a></li>
                <li><a href="{{ route('roommates.index') }}" @class(['active' => request()->routeIs('roommates.*')])>شريك سكن</a></li>
                <li><a href="{{ route('theme.contact') }}" @class(['active' => request()->routeIs('theme.contact')]) @if(request()->routeIs('theme.contact')) aria-current="page" @endif>تواصل معنا</a></li>
            </ul>
            <div class="sk-account">
                @guest
                    <a class="sk-btn sk-btn--ghost" href="{{ route('login') }}">تسجيل الدخول</a>
                    <a class="sk-btn" href="{{ route('register') }}">حساب جديد</a>
                @else
                    @php $unread = Auth::user()->unreadNotificationsCount(); @endphp
                    <a class="sk-bell" href="{{ route('notifications.index') }}"
                       aria-label="الإشعارات{{ $unread ? '، '.$unread.' غير مقروء' : '' }}">
                        <i class="fa-regular fa-bell" aria-hidden="true"></i>
                        @if ($unread)<span class="sk-bell-count">{{ $unread }}</span>@endif
                    </a>
                    <div class="sk-user" data-sk-user>
                        <button type="button" aria-expanded="false" aria-haspopup="true">
                            <x-user-avatar :user="Auth::user()" :size="30" />
                            <span>{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div class="sk-menu">
                            @if (Route::has('favorites.index'))
                                <a href="{{ route('favorites.index') }}">مفضلتي</a>
                            @endif
                            @if (Route::has('booking-requests.index'))
                                <a href="{{ route('booking-requests.index') }}">طلباتي</a>
                            @endif
                            @if (Auth::user()->role === 'owner' && Route::has('owner.properties.index'))
                                <a href="{{ route('owner.properties.index') }}">شققي</a>
                            @endif
                            @if (Auth::user()->role === 'admin' && Route::has('dashboard'))
                                <a href="{{ route('dashboard') }}">لوحة التحكم</a>
                            @endif
                            <a href="{{ route('plans.index') }}">خططي</a>
                            <a href="{{ route('home-services.index') }}">خدمات بعد السكن</a>
                            <a href="{{ route('inspections.index') }}">معايناتي الموثقة</a>
                            <a href="{{ route('offers.index') }}">عروض الطلبة</a>
                            <a href="{{ route('handover.index') }}">هتفضى قريب</a>
                            <a href="{{ route('notifications.index') }}">إشعاراتي</a>
                            <a href="{{ route('roommates.index') }}">شريك سكن</a>
                            <a href="{{ route('profile.edit') }}">ملفي الشخصي</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">تسجيل الخروج</button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </nav>
</header>
