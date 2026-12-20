<x-guest-layout>
    <h1>تأكيد كلمة السر</h1>
    <p class="sk-auth-sub">هذه منطقة حساسة في حسابك. أكّد كلمة السر أولًا حتى نكمل.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div>
            <x-input-label for="password" value="كلمة السر" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autofocus autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="sk-submit sk-submit--block mt-6">تأكيد ومتابعة</x-primary-button>
    </form>
</x-guest-layout>
