@extends('theme.master')
@section('title', 'صفحة الأهالي')
@section('content')
    <section class="sk-wrap" style="padding-bottom:72px">
        <div class="sk-page-head">
            <p class="sk-eyebrow">عشان تطمنوا قبل القرار</p>
            <h1 class="sk-h1">{{ $property->title }}</h1>
            <p class="sk-lead">{{ $property->location }}
                @if ($property->distanceLabel()) · {{ $property->distanceLabel() }} · {{ $property->travelLabel() }} @endif</p>
        </div>

        <div class="sk-panel" style="max-width:760px">
            <h2>الأمان والقواعد</h2>
            @php
                $safety = [
                    'مشرفة أو مسؤول سكن' => $property->has_supervisor,
                    'بوابة أو أمن على العمارة' => $property->has_security_gate,
                ];
            @endphp
            <ul class="sk-reasons">
                @foreach ($safety as $label => $value)
                    <li>{{ $label }}:
                        @if ($value === null) لسه ما اتقالتش من المالك، اسألوا عنها قبل القرار
                        @elseif ($value) موجود
                        @else مش موجود @endif</li>
                @endforeach
                <li>سكن {{ ['male' => 'شباب', 'female' => 'بنات', 'all' => 'شباب أو بنات'][$property->gender] ?? '' }}،
                    {{ $property->rooms }} غرف وبيكفي {{ $property->tenants }}</li>
                <li>السعر {{ number_format((float) $property->price) }} جنيه
                    @if ($property->deposit) والتأمين {{ number_format((float) $property->deposit) }} جنيه @endif</li>
            </ul>
            @if ($property->house_rules)
                <h3>قواعد السكن زي ما كتبها المالك</h3>
                <p>{{ $property->house_rules }}</p>
            @else
                <p class="sk-hint">المالك لسه ما كتبش قواعد السكن هنا. ما بنخترعش قواعد من عندنا، فاسألوه عن مواعيد الدخول والزيارات قبل القرار.</p>
            @endif
        </div>

        <div class="sk-panel" style="max-width:760px;margin-top:20px">
            <h2>رأي الطلبة</h2>
            @if ($property->averageRating())
                <p>متوسط التقييم {{ $property->averageRating() }} من 5، من {{ $property->reviewsCount() }} تقييم.</p>
                @foreach ($property->reviews->take(3) as $review)
                    <p>{{ $review->rating }} من 5 — {{ $review->comment }}</p>
                @endforeach
            @else
                <p class="sk-hint">لسه مفيش تقييمات على السكن ده.</p>
            @endif
            <p class="sk-hint">الصفحة دي من غير أسماء أو أرقام الساكنين، وتقدر تبعت رابطها لأهلك على طول من غير ما يعملوا حساب.</p>
            <a class="sk-btn" href="{{ route('theme.Property-details', ['id' => $property->id]) }}">شوف الشقة كلها</a>
        </div>
    </section>
@endsection
