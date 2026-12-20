<footer class="sk-footer">
    <div class="sk-wrap">
        <div class="sk-footer-grid">
            <div>
                <a class="sk-brand" href="{{ route('theme.index') }}">
                    <img class="sk-logo" src="{{ asset('assets/img/sakani-logo-white.png') }}" alt="سكني" width="103" height="50" loading="lazy">
                </a>
                <p>دليلك لسكن الطلاب في بني سويف: شقق معروضة ببيانات مالكها مباشرة، وخدمات المدينة اللي هتحتاجها حواليك.</p>
            </div>
            <nav aria-label="روابط سريعة">
                <h3>روابط سريعة</h3>
                <ul>
                    <li><a href="{{ route('theme.index') }}">الرئيسية</a></li>
                    <li><a href="{{ route('theme.properties') }}">السكن المتاح</a></li>
                    <li><a href="{{ route('theme.services') }}">خدمات المدينة</a></li>
                    <li><a href="{{ route('home-services.index') }}">خدمات بعد السكن</a></li>
                    <li><a href="{{ route('offers.index') }}">عروض الطلبة</a></li>
                    <li><a href="{{ route('theme.contact') }}">تواصل معنا</a></li>
                    @guest
                        <li><a href="{{ route('login') }}">تسجيل الدخول</a></li>
                    @endguest
                </ul>
            </nav>
            <div>
                <h3>معلومات الاتصال</h3>
                <ul>
                    @include('theme.partials.site-phone')
                    <li><i class="fas fa-envelope" aria-hidden="true"></i><a class="sk-ltr" href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></li>
                    <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i>بني سويف، مصر</li>
                </ul>
            </div>
        </div>
        <div class="sk-copy">
            <span>© {{ date('Y') }} سكني — كل الحقوق محفوظة</span>
            <span>سكن طلاب بني سويف</span>
        </div>
    </div>
</footer>
