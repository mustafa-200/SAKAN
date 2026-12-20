{{-- ربط سجل المالك بحساب دخوله. اختياري: مالك بلا حساب تفضل شققه
     شغالة في الموقع، بس هو نفسه ما يقدرش يدخل يعدّلها أو يشوف طلباتها.
     المتغيرات: $owner (null عند الإضافة) · $ownerUsers --}}
@php
    $owner = $owner ?? null;
    $ownerUsers = $ownerUsers ?? collect();
    $selectedUser = old('user_id', $owner->user_id ?? null);
@endphp

<div class="form-group">
    <label for="user_id">حساب المالك على الموقع</label>
    <select class="form-control @error('user_id') is-invalid @enderror" id="user_id" name="user_id">
        <option value="" {{ $selectedUser ? '' : 'selected' }}>بدون حساب</option>
        @foreach ($ownerUsers as $account)
            <option value="{{ $account->id }}" {{ $selectedUser == $account->id ? 'selected' : '' }}>
                {{ $account->name }} — {{ $account->email }}
            </option>
        @endforeach
    </select>
    <small class="sk-hint">
        لو ربطته بحسابه، هيقدر يدخل بنفسه يضيف شققه ويعدّلها ويشوف طلبات الحجز اللي جات له.
        لو سبته بدون حساب، الإدارة بس هي اللي تدير شققه.
    </small>
    @if ($ownerUsers->isEmpty())
        <small class="sk-hint">لا توجد حسابات مالكين مسجلة بعد. المالك يسجّل حسابه في الموقع أولًا، وبعدها اربطه من هنا.</small>
    @endif
    @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
