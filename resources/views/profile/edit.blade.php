<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl leading-tight">حسابي</h2>
        <p class="text-sm mt-1" style="color:var(--sk-muted)">بياناتك وكلمة السر، وحذف الحساب إن احتجت.</p>
    </x-slot>

    <div class="py-8 pb-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="sk-profile-card">
                <div class="max-w-xl">
                    @include('profile.partials.update-avatar-form')
                </div>
            </div>

            <div class="sk-profile-card">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="sk-profile-card">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="sk-profile-card sk-profile-card--danger">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
