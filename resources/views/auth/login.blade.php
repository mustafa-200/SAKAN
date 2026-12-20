<x-guest-layout>
    {-- ملحوظة: /login الحي يعرض theme.login حاليًا؛ هذه شاشة Breeze محدّثة
         بنفس الهوية وجاهزة إن رجع الكنترولر إليها. --}
    <h1>تسجيل الدخول</h1>
    <p class="sk-auth-sub">ادخل ببريدك الإلكتروني للوصول إلى حسابك ولوحة التحكم.</p>

    <x-auth-session-status class="sk-status mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <x-input-label for="email" value="البريد الإلكتروني" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="كلمة السر" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="sk-auth-row">
            <label for="remember_me" class="inline-flex items-center" style="gap:8px">
                <input id="remember_me" type="checkbox" name="remember">
                <span class="text-sm">تذكّرني على هذا الجهاز</span>
            </label>
            @if (Route::has('password.request'))
                <a class="font-bold text-sm" style="color:var(--sk-primary)" href="{{ route('password.request') }}">نسيت كلمة السر؟</a>
            @endif
        </div>

        <x-primary-button class="sk-submit sk-submit--block mt-6">تسجيل الدخول</x-primary-button>

        <p class="text-sm mt-5" style="color:var(--sk-muted)">
            ليس لديك حساب؟ <a class="font-bold text-sm" style="color:var(--sk-primary)" href="{{ route('register') }}">أنشئ حسابًا</a>
        </p>
    </form>
</x-guest-layout>
