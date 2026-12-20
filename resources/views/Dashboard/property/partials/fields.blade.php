{{-- حقول الشقة كاملة في مكان واحد، لأن نموذج الأدمن ونموذج المالك
     يرسلان الحقول نفسها بالضبط، والفرق الوحيد أن الأدمن يختار المالك.
     المتغيرات: $property (null عند الإضافة) · $owners (الأدمن فقط)
     · $imagesRequired (الصورة إلزامية عند الإنشاء). --}}
@php
    $property = $property ?? null;
    $owners = $owners ?? null;
    $imagesRequired = $imagesRequired ?? false;

    $gender = old('gender', $property->gender ?? 'all');
    $unitType = old('unit_type', $property->unit_type ?? 'apartment');
    // الحقل المخفي قبل كل مربع يضمن وصول صفر عند إلغاء العلامة،
    // فيبقى old() صادقًا بعد خطأ تحقق بدل الرجوع لقيمة قاعدة البيانات.
    $isAvailable = old('is_available', $property->is_available ?? 1);
    $isFurnished = old('is_furnished', $property->is_furnished ?? 0);
@endphp

<fieldset class="sk-fieldset">
    <legend>بيانات الشقة</legend>

    <div class="form-group">
        <label for="title">عنوان الشقة <span class="sk-req" aria-hidden="true">*</span></label>
        <input type="text" class="form-control @error('title') is-invalid @enderror"
            id="title" name="title" value="{{ old('title', $property->title ?? '') }}" required maxlength="255"
            placeholder="مثال: شقة مفروشة قرب الجامعة">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label for="description">الوصف <span class="sk-req" aria-hidden="true">*</span></label>
        <textarea class="form-control @error('description') is-invalid @enderror"
            id="description" name="description" rows="4" required
            placeholder="التشطيب، الأثاث، ما يشمله السعر، وأي شروط للسكن">{{ old('description', $property->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    @if ($owners !== null)
        <div class="form-group">
            <label for="owner_id">المالك <span class="sk-req" aria-hidden="true">*</span></label>
            <select class="form-control @error('owner_id') is-invalid @enderror" id="owner_id" name="owner_id" required>
                <option value="" disabled {{ old('owner_id', $property->owner_id ?? null) ? '' : 'selected' }}>اختر المالك</option>
                @foreach ($owners as $owner)
                    <option value="{{ $owner->id }}"
                        {{ old('owner_id', $property->owner_id ?? null) == $owner->id ? 'selected' : '' }}>{{ $owner->name }}</option>
                @endforeach
            </select>
            @if ($owners->isEmpty())
                <small class="sk-hint">لا يوجد مالكون بعد — <a href="{{ route('owners.create') }}">أضف مالكًا أولًا</a> ثم عد إلى هنا.</small>
            @endif
            @error('owner_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @endif
</fieldset>

<fieldset class="sk-fieldset">
    <legend>نوع السكن ولمن</legend>

    <div class="sk-grid-2">
        <div class="form-group">
            <label for="unit_type">نوع الوحدة <span class="sk-req" aria-hidden="true">*</span></label>
            <select class="form-control @error('unit_type') is-invalid @enderror" id="unit_type" name="unit_type" required>
                <option value="apartment" {{ $unitType === 'apartment' ? 'selected' : '' }}>شقة كاملة</option>
                <option value="room" {{ $unitType === 'room' ? 'selected' : '' }}>غرفة</option>
                <option value="bed" {{ $unitType === 'bed' ? 'selected' : '' }}>سرير</option>
                <option value="studio" {{ $unitType === 'studio' ? 'selected' : '' }}>استوديو</option>
            </select>
            @error('unit_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="gender">السكن لمن؟ <span class="sk-req" aria-hidden="true">*</span></label>
            <select class="form-control @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                <option value="all" {{ $gender === 'all' ? 'selected' : '' }}>طلاب وطالبات</option>
                <option value="male" {{ $gender === 'male' ? 'selected' : '' }}>طلاب فقط</option>
                <option value="female" {{ $gender === 'female' ? 'selected' : '' }}>طالبات فقط</option>
            </select>
            @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="sk-grid-2">
        <div class="form-group">
            <input type="hidden" name="is_available" value="0">
            <label class="sk-check" for="is_available">
                <input type="checkbox" id="is_available" name="is_available" value="1"
                    {{ $isAvailable ? 'checked' : '' }}>
                <span>
                    <strong>متاحة للحجز الآن</strong>
                    <small>لو اتحجزت، شيل العلامة وستظهر للطلاب أنها غير متاحة.</small>
                </span>
            </label>
            @error('is_available')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <input type="hidden" name="is_furnished" value="0">
            <label class="sk-check" for="is_furnished">
                <input type="checkbox" id="is_furnished" name="is_furnished" value="1"
                    {{ $isFurnished ? 'checked' : '' }}>
                <span>
                    <strong>مفروشة</strong>
                    <small>فيها أثاث جاهز للسكن من أول يوم.</small>
                </span>
            </label>
            @error('is_furnished')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
</fieldset>

<fieldset class="sk-fieldset">
    <legend>السعر والسعة</legend>

    <div class="sk-grid-2">
        <div class="form-group">
            <label for="price">السعر الشهري بالجنيه <span class="sk-req" aria-hidden="true">*</span></label>
            <input type="number" class="form-control @error('price') is-invalid @enderror"
                id="price" name="price" value="{{ old('price', $property->price ?? '') }}" required min="0" step="any" inputmode="decimal">
            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="deposit">التأمين بالجنيه</label>
            <input type="number" class="form-control @error('deposit') is-invalid @enderror"
                id="deposit" name="deposit" value="{{ old('deposit', $property->deposit ?? '') }}" min="0" step="any" inputmode="decimal">
            <small class="sk-hint">اختياري. اتركه فارغًا لو لا يوجد تأمين.</small>
            @error('deposit')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="rooms">عدد الغرف <span class="sk-req" aria-hidden="true">*</span></label>
            <input type="number" class="form-control @error('rooms') is-invalid @enderror"
                id="rooms" name="rooms" value="{{ old('rooms', $property->rooms ?? '') }}" required min="1" inputmode="numeric">
            @error('rooms')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="bathroom">عدد الحمّامات <span class="sk-req" aria-hidden="true">*</span></label>
            <input type="number" class="form-control @error('bathroom') is-invalid @enderror"
                id="bathroom" name="bathroom" value="{{ old('bathroom', $property->bathroom ?? '') }}" required min="1" inputmode="numeric">
            @error('bathroom')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="tenants">عدد المستأجرين <span class="sk-req" aria-hidden="true">*</span></label>
            <input type="number" class="form-control @error('tenants') is-invalid @enderror"
                id="tenants" name="tenants" value="{{ old('tenants', $property->tenants ?? '') }}" required min="1" inputmode="numeric">
            @error('tenants')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</fieldset>

<fieldset class="sk-fieldset">
    <legend>الموقع</legend>

    <div class="form-group">
        <label for="location">العنوان بالكلام <span class="sk-req" aria-hidden="true">*</span></label>
        <input type="text" class="form-control @error('location') is-invalid @enderror"
            id="location" name="location" value="{{ old('location', $property->location ?? '') }}" required
            placeholder="الحي أو الشارع وأقرب علامة مميزة">
        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
        <label>مكان الشقة على الخريطة</label>
        <p class="sk-map-help">دوس على الخريطة في مكان الشقة بالظبط، أو حرّك العلامة لحد ما توصل له.</p>

        <div id="property-map" class="sk-map" aria-label="خريطة بني سويف لاختيار موقع الشقة"></div>
        <p id="property-map-fallback" class="sk-map-fallback" hidden>
            الخريطة مش متاحة دلوقتي. تقدر تكتب الإحداثيات بإيدك تحت، أو تسيبها فاضية وتكمل عادي.
        </p>

        <small class="sk-hint">اختيارية، بس الشقة اللي لها مكان على الخريطة بتتلاقى أسرع.</small>
    </div>

    <div class="sk-grid-2">
        <div class="form-group">
            <label for="latitude">خط العرض</label>
            <input type="number" class="form-control @error('latitude') is-invalid @enderror"
                id="latitude" name="latitude" value="{{ old('latitude', $property->latitude ?? '') }}"
                min="-90" max="90" step="any" inputmode="decimal" placeholder="29.0661">
            @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="longitude">خط الطول</label>
            <input type="number" class="form-control @error('longitude') is-invalid @enderror"
                id="longitude" name="longitude" value="{{ old('longitude', $property->longitude ?? '') }}"
                min="-180" max="180" step="any" inputmode="decimal" placeholder="31.0994">
            @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</fieldset>


<fieldset class="sk-fieldset">
    <legend>هتفضى إمتى، وليالي الامتحانات، وأمان الأهالي</legend>
    <p class="sk-hint">كلها اختيارية. اللي تسيبه فاضي مش هيظهر للطالب، ومفيش حاجة بتتخترع مكانك.</p>
    <div class="sk-grid-2">
        <div class="form-group">
            <label for="vacant_from">هتفضى يوم</label>
            <input type="date" class="form-control @error('vacant_from') is-invalid @enderror" id="vacant_from" name="vacant_from"
                value="{{ old('vacant_from', isset($property) && $property->vacant_from ? $property->vacant_from->format('Y-m-d') : '') }}">
            @error('vacant_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label for="nightly_price">سعر الليلة في الامتحانات</label>
            <input type="number" class="form-control" id="nightly_price" name="nightly_price" min="0"
                value="{{ old('nightly_price', $property->nightly_price ?? '') }}">
        </div>
        <div class="form-group">
            <label for="weekly_price">سعر الأسبوع</label>
            <input type="number" class="form-control" id="weekly_price" name="weekly_price" min="0"
                value="{{ old('weekly_price', $property->weekly_price ?? '') }}">
        </div>
        @foreach (['has_supervisor' => 'في مشرفة أو مسؤول سكن؟', 'has_security_gate' => 'في بوابة أو أمن؟'] as $field => $label)
            <div class="form-group">
                <label for="{{ $field }}">{{ $label }}</label>
                <select class="form-control" id="{{ $field }}" name="{{ $field }}">
                    <option value="">لسه مش هقول</option>
                    <option value="1" @selected(old($field, isset($property) && $property->$field !== null ? (int) $property->$field : '') == 1 && old($field, isset($property) ? $property->$field : null) !== null)>أيوه</option>
                    <option value="0" @selected(isset($property) && $property->$field === false && old($field) === null)>لأ</option>
                </select>
            </div>
        @endforeach
    </div>
    <div class="form-group">
        <label for="house_rules">قواعد السكن للأهالي</label>
        <textarea class="form-control" id="house_rules" name="house_rules" maxlength="2000"
            placeholder="مواعيد الدخول، الزيارات، ومين المسؤول.">{{ old('house_rules', $property->house_rules ?? '') }}</textarea>
    </div>
</fieldset>

<fieldset class="sk-fieldset">
    <legend>الصور</legend>

    <div class="form-group">
        <label for="images">
            {{ $imagesRequired ? 'صور الشقة' : 'رفع صور جديدة' }}
            @if ($imagesRequired)<span class="sk-req" aria-hidden="true">*</span>@endif
        </label>
        <input type="file" id="images" name="images[]"
            class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror"
            accept="image/jpeg,image/png,image/gif,image/webp" multiple {{ $imagesRequired ? 'required' : '' }}>
        <small class="sk-hint">
            {{ $imagesRequired
                ? 'صورة واحدة على الأقل، بحد أقصى 2 ميجابايت للصورة. ستظهر معاينة هنا قبل الحفظ.'
                : 'اختيارية. تُضاف إلى الصور الحالية ولا تستبدلها. 2 ميجابايت كحد أقصى للصورة.' }}
        </small>
        @error('images')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        @error('images.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
</fieldset>
