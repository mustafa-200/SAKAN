@extends('theme.master')

@section('title', 'عروض الطلبة')

@section('content')
    <section class="sk-wrap" style="padding-bottom:56px">
        <div class="sk-page-head">
            <p class="sk-eyebrow">إعلانات</p>
            <h1 class="sk-h1">عروض الطلبة</h1>
            <p class="sk-lead">عروض محلات ومطاعم حوالين الجامعة للطلبة. دي إعلانات، وسكني مش طرف في البيع، فاتأكد من العرض مع المحل نفسه.</p>
        </div>

        @if ($ads->isNotEmpty())
            <div class="sk-grid sk-grid--3" style="margin-top:24px">
                @foreach ($ads as $ad)
                    <article class="sk-card">
                        <div class="sk-card-media">
                            @if ($ad->image_path)
                                <img src="{{ asset('storage/'.$ad->image_path) }}" alt="إعلان {{ $ad->business_name }}" loading="lazy" width="600" height="400">
                            @else
                                <span class="sk-noimg"><i class="fa-solid fa-store" aria-hidden="true"></i>إعلان</span>
                            @endif
                            <span class="sk-badge">إعلان</span>
                        </div>
                        <div class="sk-card-body">
                            <h3>{{ $ad->business_name }}</h3>
                            <p style="margin:0">{{ $ad->offer_text }}</p>
                            @if ($ad->student_discount)
                                <p class="sk-ad-discount">{{ $ad->student_discount }}</p>
                            @endif
                            <p class="sk-hint">
                                العرض لحد
                                <span class="sk-ltr">{{ $ad->ends_on->format('Y/m/d') }}</span>
                            </p>
                            <div class="sk-card-foot">
                                @if ($ad->link_url || $ad->phone)
                                    <a class="sk-btn sk-btn--alt" href="{{ route('ads.click', $ad) }}"
                                       @if ($ad->link_url) target="_blank" rel="noopener sponsored" @endif>
                                        {{ $ad->link_url ? 'شوف العرض' : 'كلّمهم' }}
                                    </a>
                                @endif
                                @if ($ad->phone)<span class="sk-ltr">{{ $ad->phone }}</span>@endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="sk-empty" style="margin-top:24px">
                <h3>مفيش عروض شغالة دلوقتي</h3>
                <p>تابعنا، العروض الجديدة هتظهر هنا وفي الرئيسية.</p>
                <a class="sk-btn" href="{{ route('theme.index') }}">الرجوع للرئيسية</a>
            </div>
        @endif
    </section>
@endsection
