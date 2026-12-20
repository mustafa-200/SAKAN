<section>
    <header>
        <h2 class="text-lg font-extrabold">صورتك</h2>
        <p class="mt-1 text-sm" style="color:var(--sk-muted)">
            بتظهر جنب اسمك في الموقع وتقييماتك وطلباتك. لو ما رفعتش صورة، بيظهر أول حرف من اسمك.
        </p>
    </header>

    <div class="sk-avatar-row">
        <x-user-avatar :user="$user" :size="88" />

        <div>
            <form method="post" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data">
                @csrf
                <label for="avatar">{{ $user->avatar_path ? 'غيّر الصورة' : 'ارفع صورة' }}</label>
                <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" required>
                <p class="sk-hint">JPG أو PNG أو WebP، لحد 2 ميجا. بتتقص مربع وتتصغر لوحدها.</p>
                <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
                <button type="submit" class="sk-submit" style="margin-top:12px">
                    {{ $user->avatar_path ? 'حفظ الصورة الجديدة' : 'حفظ الصورة' }}
                </button>
            </form>

            @if ($user->avatar_path)
                <form method="post" action="{{ route('profile.avatar.destroy') }}" style="margin-top:10px"
                      onsubmit="return confirm('تشيل صورتك؟ هيرجع أول حرف من اسمك.')">
                    @csrf
                    @method('delete')
                    <button type="submit" class="sk-avatar-remove">شيل الصورة</button>
                </form>
            @endif

            @if (session('status') === 'avatar-updated')
                <p class="sk-saved" style="margin-top:10px">الصورة اتحفظت ✓</p>
            @elseif (session('status') === 'avatar-removed')
                <p class="sk-saved" style="margin-top:10px">الصورة اتشالت ✓</p>
            @endif
        </div>
    </div>
</section>
