<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">

        {{-- عنوان لكل شاشة حساب بدل اسم التطبيق وحده --}}
        <title>{{ [
            'login' => 'تسجيل الدخول',
            'register' => 'إنشاء حساب',
            'password.request' => 'استعادة كلمة السر',
            'password.reset' => 'كلمة سر جديدة',
            'password.confirm' => 'تأكيد كلمة السر',
            'verification.notice' => 'تأكيد البريد الإلكتروني',
        ][request()->route()?->getName()] ?? 'حسابي' }} | سكني</title>
        <link rel="icon" type="image/png" href="{{ asset('assets/img/sakani-favicon.png') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        {{-- هوية سكني فوق Tailwind، أخيرًا عمدًا --}}
        <link rel="stylesheet" href="{{ asset('css/sakani-dashboard.css') }}">
    </head>
    <body class="sakani-auth antialiased">
        <div class="sk-auth-shell">
            <aside class="sk-auth-side">
                <a href="{{ route('theme.index') }}" class="sk-brand">
                    <img class="sk-logo" src="{{ asset('assets/img/sakani-logo.png') }}" alt="سكني">
                    <span class="sk-brand-sub">سكن الطلاب وخدمات المدينة</span>
                </a>
                <div>
                    <h2>شقتك وخدمات مدينتك في مكان واحد</h2>
                    <p>حسابك هو طريقك لإدارة الشقق والمالكين والخدمات وطلبات التواصل من لوحة التحكم.</p>
                </div>
                <p style="font-size:.82rem">© {{ date('Y') }} فريق سكني</p>
            </aside>

            <main class="sk-auth-main">
                <div class="sk-auth-card">
                    {{ $slot }}
                    <a href="{{ route('theme.index') }}" class="sk-auth-back">→ الرجوع للموقع</a>
                </div>
            </main>
        </div>
        <script src="{{ asset('js/sakani-dashboard.js') }}"></script>
    </body>
</html>
