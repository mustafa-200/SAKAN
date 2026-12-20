@extends('theme.master')

@section('title', 'السكن المتاح في بني سويف')

@section('content')
    @php
        // الفلاتر كلها من السيرفر، وروابط الصفحات لازم تشيلها معاها
        $properties->appends(request()->query());
        $hasFilters = collect(request()->only(['q', 'gender', 'unit_type', 'available', 'furnished', 'max_price']))
            ->filter(fn ($value) => $value !== null && $value !== '')->isNotEmpty();
        $favoriteIds = auth()->check() && method_exists(auth()->user(), 'favorites')
            ? auth()->user()->favorites()->pluck('property_id')->all()
            : [];
    @endphp

    <section class="sk-wrap">
        <div class="sk-page-head">
            <p class="sk-eyebrow">سكن طلاب بني سويف</p>
            <h1 class="sk-h1">السكن المتاح</h1>
            <p class="sk-lead">كل الشقق المعروضة على سكني. ضيّق الاختيار بالفلاتر، وافتح أي سكن عشان تشوف صوره ومكانه وبيانات مالكه.</p>
        </div>

        <form class="sk-filters" method="GET" action="{{ route('theme.properties') }}" role="search">
            <div class="sk-filters-grid">
                <div class="sk-field">
                    <label for="filter-q">ابحث بالاسم أو المكان</label>
                    <input type="search" id="filter-q" name="q" value="{{ request('q') }}"
                           placeholder="مثال: الشيماء" autocomplete="off">
                </div>
                <div class="sk-field">
                    <label for="filter-gender">السكن لمن؟</label>
                    <select id="filter-gender" name="gender">
                        <option value="">أي سكن</option>
                        <option value="male" @selected(request('gender') === 'male')>شباب</option>
                        <option value="female" @selected(request('gender') === 'female')>بنات</option>
                        <option value="all" @selected(request('gender') === 'all')>الكل</option>
                    </select>
                </div>
                <div class="sk-field">
                    <label for="filter-unit">نوع الوحدة</label>
                    <select id="filter-unit" name="unit_type">
                        <option value="">كل الأنواع</option>
                        <option value="apartment" @selected(request('unit_type') === 'apartment')>شقة</option>
                        <option value="room" @selected(request('unit_type') === 'room')>غرفة</option>
                        <option value="bed" @selected(request('unit_type') === 'bed')>سرير</option>
                        <option value="studio" @selected(request('unit_type') === 'studio')>استوديو</option>
                    </select>
                </div>
                <div class="sk-field">
                    <label for="filter-price">أعلى سعر بالجنيه</label>
                    <input type="number" id="filter-price" name="max_price" value="{{ request('max_price') }}"
                           min="0" step="50" inputmode="numeric" placeholder="من غير حد">
                </div>
                <div class="sk-field">
                    <label for="filter-sort">الترتيب</label>
                    <select id="filter-sort" name="sort">
                        <option value="newest" @selected(request('sort', 'newest') === 'newest')>الأحدث</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>السعر: من الأقل</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>السعر: من الأعلى</option>
                        <option value="nearest" @selected(request('sort') === 'nearest')>الأقرب للجامعة</option>
                    </select>
                </div>
            </div>

            <div class="sk-filters-foot">
                <label class="sk-check">
                    <input type="checkbox" name="available" value="1" @checked(request('available'))>
                    المتاح بس
                </label>
                <label class="sk-check">
                    <input type="checkbox" name="furnished" value="1" @checked(request('furnished'))>
                    المفروش بس
                </label>
                <div class="sk-filters-actions">
                    @if ($hasFilters)
                        <a class="sk-btn sk-btn--ghost" href="{{ route('theme.properties') }}">مسح الفلاتر</a>
                    @endif
                    <button class="sk-btn" type="submit">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> عرض السكن
                    </button>
                </div>
            </div>
        </form>

        @if ($properties->isNotEmpty())
            <p class="sk-count">
                لقينا {{ $properties->total() }} سكن
                @if ($properties->hasPages())
                    — صفحة {{ $properties->currentPage() }} من {{ $properties->lastPage() }}
                @endif
            </p>

            <div class="sk-grid sk-grid--3">
                @foreach ($properties as $property)
                    @include('theme.partials.property-card')
                @endforeach
            </div>

            @include('theme.partials.pagination', ['paginator' => $properties])

            @unless ($properties->hasPages())
                <div style="padding-bottom:72px"></div>
            @endunless
        @elseif ($hasFilters)
            <div class="sk-empty" style="margin:32px 0 72px">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <h3>ما لقيناش سكن بالاختيارات دي</h3>
                <p>خفّف فلتر أو ارفع أعلى سعر، أو امسح الفلاتر وشوف كل المعروض.</p>
                <a class="sk-btn" href="{{ route('theme.properties') }}">عرض كل السكن</a>
            </div>
        @else
            <div class="sk-empty" style="margin:32px 0 72px">
                <i class="fa-solid fa-house" aria-hidden="true"></i>
                <h3>لسه ما فيش سكن معروض</h3>
                <p>سيب لنا رسالة وهنقولك أول ما ينزل سكن جديد.</p>
                <a class="sk-btn" href="{{ route('theme.contact') }}">تواصل معنا</a>
            </div>
        @endif
    </section>
@endsection
