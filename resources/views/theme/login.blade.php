<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | سكني</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/sakani-favicon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sakani-site.css') }}">
</head>
<body class="sk-auth">
    <div class="sk-auth-grid">
        <aside class="sk-auth-side">
            <a class="sk-brand" href="{{ route('theme.index') }}">
                <img class="sk-logo" src="{{ asset('assets/img/sakani-logo.png') }}" alt="سكني" width="103" height="50">
                <span class="sk-brand-sub">سكن طلاب بني سويف</span>
            </a>
            <div>
                <h2>سكنك في بني سويف أقرب مما تتخيل</h2>
                <p>شقق بصورها وسعرها وبيانات مالكها، وخدمات المدينة حواليك في مكان واحد.</p>
            </div>
            <p style="font-size:.9rem">سكن من المالك مباشرة، من غير عمولة.</p>
        </aside>
        <main class="sk-auth-main">
            <a class="sk-back" href="{{ route('theme.index') }}">← رجوع للرئيسية</a>
            <h1>أهلًا بيك تاني</h1>
            <p class="sk-lead" style="margin:0 0 24px">سجّل دخولك عشان تكمل تدوير على سكنك.</p>
            @if (session('status'))
                <div class="sk-alert sk-alert--ok" role="status">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="sk-alert sk-alert--err" role="alert">{{ session('error') }}</div>
            @endif
            <form class="sk-form" id="loginForm" method="POST" action="{{ route('login') }}" data-sk-once>
                @csrf
                <div class="sk-field">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" dir="ltr" @class(['is-invalid' => $errors->has('email')]) @error('email') aria-describedby="err-email" aria-invalid="true" @enderror>
                    @error('email')<p class="sk-error" id="err-email">{{ $message }}</p>@enderror
                </div>
            <div class="sk-field">
                <label for="password">كلمة السر</label>
                <div class="sk-pw">
                    <input type="password" id="password" name="password" required autocomplete="current-password" dir="ltr" @class(['is-invalid' => $errors->has('password')]) @error('password') aria-describedby="err-password" aria-invalid="true" @enderror>
                    <button type="button" data-sk-toggle-pw="password" aria-label="إظهار كلمة السر"><i class="fa-regular fa-eye" aria-hidden="true"></i></button>
                </div>
                @error('password')<p class="sk-error" id="err-password">{{ $message }}</p>@enderror
            </div>
                <div class="sk-auth-links">
                    <label class="sk-check"><input type="checkbox" name="remember"> افتكرني</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">نسيت كلمة السر؟</a>
                    @endif
                </div>
                <button class="sk-btn" type="submit">تسجيل الدخول</button>
            </form>
            <p class="sk-switch">لسه ما عندكش حساب؟ <a href="{{ route('register') }}">اعمل حساب جديد</a></p>
        </main>
    </div>
    <script src="{{ asset('js/sakani-site.js') }}" defer></script>
</body>
</html>
