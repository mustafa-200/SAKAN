<x-guest-layout>
    <h1>استعادة كلمة السر</h1>
    <p class="sk-auth-sub">اكتب بريد حسابك وسنرسل إليه رابطًا لاختيار كلمة سر جديدة. إن لم تصلك الرسالة، راجع مجلد الرسائل غير المرغوبة.</p>

    <x-auth-session-status class="sk-status mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div>
            <x-input-label for="email" value="البريد الإلكتروني" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="name@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="sk-submit sk-submit--block mt-6">إرسال رابط الاستعادة</x-primary-button>

        <p class="text-sm mt-5" style="color:var(--sk-muted)">
            تذكّرتها؟ <a class="font-bold text-sm" style="color:var(--sk-primary)" href="{{ route('login') }}">ارجع لتسجيل الدخول</a>
        </p>
    </form>
</x-guest-layout>
