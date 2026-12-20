<section>
    <header>
        <h2 class="text-lg font-extrabold">
            بيانات الحساب
        </h2>

        <p class="mt-1 text-sm" style="color:var(--sk-muted)">
            حدّث اسمك وبريدك الإلكتروني. تغيير البريد يلغي تأكيده حتى تؤكّد الجديد.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="الاسم" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="البريد الإلكتروني" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2">
                        بريدك الإلكتروني غير مؤكّد بعد.

                        <button form="send-verification" class="text-sm font-bold" style="color:var(--sk-primary)">
                            أعد إرسال رسالة التأكيد.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="sk-status mt-2">
                            أُرسل رابط تأكيد جديد إلى بريدك الإلكتروني.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="sk-submit">حفظ</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="sk-saved"
                >تم الحفظ ✓</p>
            @endif
        </div>
    </form>
</section>
