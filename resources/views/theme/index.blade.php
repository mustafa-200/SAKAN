@extends('theme.master')

@section('title', 'سكن طلاب بني سويف من المالك مباشرة')

@section('content')
    @php
        $heroProperty = $properties->first(fn ($p) => $p->images->isNotEmpty());
        $favoriteIds = auth()->check() && method_exists(auth()->user(), 'favorites')
            ? auth()->user()->favorites()->pluck('property_id')->all()
            : [];
    @endphp

    <section class="sk-hero">
        <div class="sk-wrap sk-hero-grid">
            <div>
                <p class="sk-eyebrow">دليلك السكني في بني سويف</p>
                <h1>لقي سكنك الجامعي <em>من المالك مباشرة</em>، من غير عمولة</h1>
                <p class="sk-lead">تصفح الشقق المعروضة بصورها وسعرها وعدد غرفها، وكلّم صاحب السكن بنفسك من بياناته في صفحة كل سكن. وكمان هتلاقي خدمات المدينة اللي حواليك.</p>

                <form class="sk-searchbar" action="{{ route('theme.properties') }}" method="GET" role="search">
                    <label class="sk-sr" for="hero-q">ابحث باسم السكن أو المكان</label>
                    <input type="search" id="hero-q" name="q" placeholder="ابحث بالمكان أو اسم السكن… مثال: الشيماء">
                    <button class="sk-btn" type="submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> بحث</button>
                </form>

                <div class="sk-hero-actions">
                    <a class="sk-btn sk-btn--alt" href="{{ route('theme.properties') }}">شوف كل السكن</a>
                    <a class="sk-link" href="{{ route('theme.services') }}">خدمات المدينة ←</a>
                </div>

                <div class="sk-stats" aria-label="أرقام سكني الحالية">
                    <div class="sk-stat"><b>{{ $propertiesCount }}</b><span>سكن معروض</span></div>
                    <div class="sk-stat"><b>{{ $servicesCount }}</b><span>خدمة في المدينة</span></div>
                    <div class="sk-stat"><b>{{ $placesCount }}</b><span>منطقة ومكان</span></div>
                </div>
            </div>

            @if ($heroProperty)
                <figure class="sk-hero-photo">
                    <img src="{{ asset($heroProperty->images->first()->image_path) }}" alt="صورة {{ $heroProperty->title }}" width="800" height="600" fetchpriority="high">
                    <figcaption>
                        {{ $heroProperty->title }} — {{ $heroProperty->location }} ·
                        <a href="{{ route('theme.Property-details', ['id' => $heroProperty->id]) }}">شوفه</a>
                    </figcaption>
                </figure>
            @endif
        </div>
    </section>

    @include('theme.partials.ads-slider')

    <section class="sk-section sk-how">
        <div class="sk-wrap">
            <p class="sk-eyebrow">إزاي سكني بيشتغل؟</p>
            <h2 class="sk-h2">ثلاث خطوات، وانت اللي بتكلم المالك</h2>
            <div class="sk-steps">
                <div class="sk-step"><b class="num">1</b><h3>تصفح وقارن</h3><p>شوف الصور والسعر والمكان وعدد الغرف والحمّامات في كل كارت.</p></div>
                <div class="sk-step"><b class="num">2</b><h3>افتح التفاصيل</h3><p>معرض صور كامل ووصف السكن وبيانات مالكه في صفحة واحدة.</p></div>
                <div class="sk-step"><b class="num">3</b><h3>كلّم المالك</h3><p>اتصل بيه مباشرة واتفق معاه، من غير وسيط ولا عمولة.</p></div>
            </div>
        </div>
    </section>

    <section class="sk-section" id="properties">
        <div class="sk-wrap">
            <div class="sk-section-head">
                <div>
                    <p class="sk-eyebrow">سكن معروض الآن</p>
                    <h2 class="sk-h2">شقق معروضة على سكني</h2>
                </div>
                <a class="sk-link" href="{{ route('theme.properties') }}">عرض كل السكن ({{ $propertiesCount }}) ←</a>
            </div>
            @if ($properties->isNotEmpty())
                <div class="sk-grid">
                    @foreach ($properties as $property)
                        @include('theme.partials.property-card')
                    @endforeach
                </div>
            @else
                <div class="sk-empty">
                    <i class="fa-solid fa-house" aria-hidden="true"></i>
                    <h3>لسه ما فيش سكن معروض</h3>
                    <p>سيب لنا رسالة وهنقولك أول ما ينزل سكن جديد.</p>
                    <a class="sk-btn" href="{{ route('theme.contact') }}">تواصل معنا</a>
                </div>
            @endif
        </div>
    </section>

    <section class="sk-section" id="services" style="padding-top:0">
        <div class="sk-wrap">
            <div class="sk-section-head">
                <div>
                    <p class="sk-eyebrow">حواليك في بني سويف</p>
                    <h2 class="sk-h2">خدمات المدينة</h2>
                </div>
                <a class="sk-link" href="{{ route('theme.services') }}">عرض كل الخدمات ({{ $servicesCount }}) ←</a>
            </div>
            @if ($services->isNotEmpty())
                <div class="sk-grid">
                    @foreach ($services as $service)
                        @include('theme.partials.service-card')
                    @endforeach
                </div>
            @else
                <div class="sk-empty"><h3>لا توجد خدمات متاحة حاليًا</h3><p>تابعنا قريبًا.</p></div>
            @endif
        </div>
    </section>

    <section class="sk-section" id="contact" style="padding-top:0">
        <div class="sk-wrap">
            <div class="sk-section-head">
                <div>
                    <p class="sk-eyebrow">مش لاقي اللي بتدور عليه؟</p>
                    <h2 class="sk-h2">تواصل معنا</h2>
                </div>
            </div>
            <div class="sk-contact">
                <div class="sk-form-card">
                    @include('theme.partials.contact-form')
                </div>
                <aside class="sk-info-card">
                    <h2>بياناتنا</h2>
                    <ul>
                        @include('theme.partials.site-phone')
                        <li><i class="fas fa-envelope" aria-hidden="true"></i><a class="sk-ltr" href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></li>
                        <li><i class="fas fa-location-dot" aria-hidden="true"></i>بني سويف، مصر</li>
                    </ul>
                </aside>
            </div>
        </div>
    </section>
@endsection
