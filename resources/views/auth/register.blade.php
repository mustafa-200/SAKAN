<x-guest-layout>
    {-- ملحوظة: /register الحي يعرض theme.register حاليًا؛ هذه شاشة Breeze
         محدّثة بنفس الهوية. الحقول كما هي، ومنها تأكيد كلمة السر. --}
    <h1>إنشاء حساب</h1>
    <p class="sk-auth-sub">حساب واحد يكفي للبدء. كلمة السر 8 أحرف على الأقل.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div>
            <x-input-label for="name" value="الاسم" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="البريد الإلكتروني" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="name@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="كلمة السر" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="تأكيد كلمة السر" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="sk-submit sk-submit--block mt-6">إنشاء الحساب</x-primary-button>

        <p class="text-sm mt-5" style="color:var(--sk-muted)">
            لديك حساب بالفعل؟ <a class="font-bold text-sm" style="color:var(--sk-primary)" href="{{ route('login') }}">سجّل الدخول</a>
        </p>
    </form>
</x-guest-layout>
