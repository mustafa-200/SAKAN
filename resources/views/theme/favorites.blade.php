@extends('theme.master')

@section('title', 'مفضلتي')

@section('content')
    {{-- كل اللي في الصفحة دي مفضلة أصلًا، فمش محتاجين نسأل قاعدة البيانات تاني --}}
    @php $favoriteIds = $properties->pluck('id')->all(); @endphp

    <section class="sk-wrap">
        <div class="sk-page-head">
            <p class="sk-eyebrow">حسابك</p>
            <h1 class="sk-h1">مفضلتي</h1>
            <p class="sk-lead">السكن اللي حفظته عشان ترجع له. دوس على القلب في أي كارت لو عايز تشيله من هنا.</p>
        </div>

        @if (session('success') ?: session('status'))
            <div class="sk-alert sk-alert--ok" role="status" style="margin-top:20px">
                {{ session('success') ?: session('status') }}
            </div>
        @endif

        @if ($properties->isNotEmpty())
            <p class="sk-count" style="margin-top:24px">محفوظ عندك {{ $properties->count() }} سكن</p>
            <div class="sk-grid sk-grid--3" style="padding-bottom:72px">
                @foreach ($properties as $property)
                    @include('theme.partials.property-card')
                @endforeach
            </div>
        @else
            <div class="sk-empty" style="margin:32px 0 72px">
                <i class="fa-regular fa-heart" aria-hidden="true"></i>
                <h3>لسه ما حفظتش سكن</h3>
                <p>تصفح السكن ودوس على القلب في اللي يعجبك، وهتلاقيه مستنيك هنا.</p>
                <a class="sk-btn" href="{{ route('theme.properties') }}">تصفح السكن</a>
            </div>
        @endif
    </section>
@endsection
