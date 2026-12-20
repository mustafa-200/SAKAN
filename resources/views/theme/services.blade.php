@extends('theme.master')

@section('title', 'خدمات مدينة بني سويف')

@section('content')
    <section class="sk-wrap">
        <div class="sk-page-head">
            <p class="sk-eyebrow">حواليك في بني سويف</p>
            <h1 class="sk-h1">خدمات المدينة</h1>
            <p class="sk-lead">المطاعم والصيدليات والأماكن اللي هتحتاجها وانت ساكن هنا، بتقييمها ومكانها.</p>
        </div>

        {{-- فلاتر حقيقية من الباك إند: search / location / rating / place في ThemeController@services --}}
        <form class="sk-tools sk-tools--services" action="{{ route('theme.services') }}" method="GET" role="search">
            <div class="sk-field">
                <label for="search">ابحث بالاسم</label>
                <input type="search" id="search" name="search" value="{{ request('search') }}" placeholder="اسم الخدمة…">
            </div>
            <div class="sk-field">
                <label for="location">المكان</label>
                <select id="location" name="location">
                    <option value="">كل الأماكن</option>
                    @foreach ($locations as $location)
                        @if ($location)
                            <option value="{{ $location }}" @selected(request('location') === $location)>{{ $location }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="sk-field">
                <label for="place">المنطقة</label>
                <select id="place" name="place">
                    <option value="">كل المناطق</option>
                    @foreach ($places as $place)
                        <option value="{{ $place }}" @selected(request('place') === $place)>{{ $place }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sk-field">
                <label for="rating">التقييم على الأقل</label>
                <select id="rating" name="rating">
                    <option value="">أي تقييم</option>
                    @foreach (['3' => '3 نجوم', '4' => '4 نجوم', '4.5' => '4.5 نجوم'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('rating') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button class="sk-btn" type="submit">تصفية</button>
        </form>

        <p class="sk-count" aria-live="polite">
            {{ $services->count() }} خدمة
            @if (request()->hasAny(['search', 'location', 'rating', 'place']) && collect(request()->only(['search', 'location', 'rating', 'place']))->filter()->isNotEmpty())
                مطابقة لاختيارك · <a class="sk-link" href="{{ route('theme.services') }}">مسح الفلاتر</a>
            @endif
        </p>

        @if ($services->isNotEmpty())
            <div class="sk-grid sk-grid--3" style="padding-bottom:72px">
                @foreach ($services as $service)
                    @include('theme.partials.service-card')
                @endforeach
            </div>
        @else
            <div class="sk-empty" style="margin-bottom:72px">
                <i class="fa-solid fa-store" aria-hidden="true"></i>
                <h3>ما فيش خدمة مطابقة</h3>
                <p>خفّف الفلاتر شوية أو شوف كل خدمات المدينة.</p>
                <a class="sk-btn" href="{{ route('theme.services') }}">عرض كل الخدمات</a>
            </div>
        @endif
    </section>
@endsection
