<x-app-layout>
    {{-- غير مستخدمة حاليًا: /dashboard يعرض Dashboard.dashboard من
         DashboardController. محدّثة حتى لا تبقى شاشة إنجليزية يتيمة إن عادت. --}}
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl leading-tight">أهلًا، {{ Auth::user()->name }}</h2>
    </x-slot>

    <div class="py-8 pb-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="sk-profile-card">
                <p class="mb-5">أنت مسجّل الدخول. إدارة الشقق والمالكين والخدمات وطلبات التواصل كلها في لوحة التحكم.</p>
                <a href="{{ route('dashboard') }}" class="sk-submit inline-flex">فتح لوحة التحكم</a>
                <a href="{{ route('profile.edit') }}" class="text-sm font-bold" style="color:var(--sk-primary);margin-inline-start:16px">حسابي</a>
            </div>
        </div>
    </div>
</x-app-layout>
