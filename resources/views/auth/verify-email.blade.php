<x-guest-layout>
    <h1>تأكيد البريد الإلكتروني</h1>
    <p class="sk-auth-sub">شكرًا لانضمامك. أرسلنا رابط تأكيد إلى بريدك؛ افتحه لإكمال الحساب. إن لم تصلك الرسالة، راجع مجلد الرسائل غير المرغوبة أو اطلب رابطًا جديدًا من هنا.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="sk-status mb-4" role="status">
            أُرسل رابط تأكيد جديد إلى البريد الإلكتروني الذي سجّلت به.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <x-primary-button class="sk-submit sk-submit--block">إعادة إرسال رسالة التأكيد</x-primary-button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4" style="text-align:center">
        @csrf
        <button type="submit" class="text-sm font-bold" style="color:var(--sk-muted)">تسجيل الخروج</button>
    </form>
</x-guest-layout>
