<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حساب جديد | سكني</title>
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
                <h2>ابدأ رحلة سكنك الجامعي</h2>
                <p>اعمل حساب وتصفح الشقق المعروضة في بني سويف وكلّم المالك مباشرة.</p>
            </div>
            <p style="font-size:.9rem">سكن من المالك مباشرة، من غير عمولة.</p>
        </aside>
        <main class="sk-auth-main">
            <a class="sk-back" href="{{ route('theme.index') }}">← رجوع للرئيسية</a>
            <h1>اعمل حسابك</h1>
            <p class="sk-lead" style="margin:0 0 24px">دقيقة واحدة وتبدأ تتصفح سكن بني سويف.</p>
            <form class="sk-form" id="registerForm" method="POST" action="{{ route('register') }}" data-sk-once>
                @csrf
                <div class="sk-field">
                    <label for="name">الاسم بالكامل</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" maxlength="255" @class(['is-invalid' => $errors->has('name')]) @error('name') aria-describedby="err-name" aria-invalid="true" @enderror>
                    @error('name')<p class="sk-error" id="err-name">{{ $message }}</p>@enderror
                </div>
                <div class="sk-field">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="username" dir="ltr" maxlength="255" @class(['is-invalid' => $errors->has('email')]) @error('email') aria-describedby="err-email" aria-invalid="true" @enderror>
                    @error('email')<p class="sk-error" id="err-email">{{ $message }}</p>@enderror
                </div>
            <div class="sk-field">
                <label for="password">كلمة السر</label>
                <div class="sk-pw">
                    <input type="password" id="password" name="password" required autocomplete="new-password" dir="ltr" @class(['is-invalid' => $errors->has('password')]) @error('password') aria-describedby="err-password" aria-invalid="true" @enderror>
                    <button type="button" data-sk-toggle-pw="password" aria-label="إظهار كلمة السر"><i class="fa-regular fa-eye" aria-hidden="true"></i></button>
                </div>
                <p class="sk-hint">8 أحرف على الأقل.</p>
                @error('password')<p class="sk-error" id="err-password">{{ $message }}</p>@enderror
            </div>
                <button class="sk-btn" type="submit">إنشاء الحساب</button>
            </form>
            <p class="sk-switch">عندك حساب أصلًا؟ <a href="{{ route('login') }}">سجّل دخولك</a></p>
        </main>
    </div>
    <script src="{{ asset('js/sakani-site.js') }}" defer></script>
</body>
</html>
