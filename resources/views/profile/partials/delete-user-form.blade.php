<section class="space-y-6">
    <header>
        <h2 class="text-lg font-extrabold">
            حذف الحساب
        </h2>

        <p class="mt-1 text-sm" style="color:var(--sk-muted)">
            حذف الحساب نهائي: تُحذف بياناته كلها ولا يمكن استرجاعها. احفظ ما تحتاجه قبل الحذف.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >حذف الحساب</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-extrabold">
                هل أنت متأكد من حذف حسابك نهائيًا؟
            </h2>

            <p class="mt-1 text-sm" style="color:var(--sk-muted)">
                لا يمكن التراجع عن هذا الإجراء. اكتب كلمة السر للتأكيد.
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="كلمة السر" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full" autocomplete="current-password"
                    placeholder="كلمة السر"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    إلغاء
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    حذف الحساب
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
