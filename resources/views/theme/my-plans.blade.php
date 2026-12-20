@extends('theme.master')
@section('title', 'خططي')
@section('content')
    <section class="sk-wrap" style="padding-bottom:72px">
        <div class="sk-page-head">
            <p class="sk-eyebrow">حسابك</p>
            <h1 class="sk-h1">خططي</h1>
            <p class="sk-lead">جولات الفيديو وليالي الامتحانات والأسرة والشقق اللي سجلت اهتمامك بيها، في مكان واحد.</p>
        </div>
        @if (session('success'))<div class="sk-alert sk-alert--ok" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="sk-alert sk-alert--err" role="alert">{{ session('error') }}</div>@endif

        <h2 class="sk-h2" style="margin-top:32px">جولات الفيديو</h2>
        @forelse ($tours as $tour)
            <article class="sk-panel" style="margin-top:14px">
                <p class="sk-mate-name">{{ $tour->property?->title }}</p>
                <p>المعاد <span class="sk-ltr">{{ $tour->scheduled_at->format('Y/m/d H:i') }}</span>
                    · {{ \App\Models\VideoTour::STATUS_LABELS[$tour->status] ?? $tour->status }}</p>
                @if ($tour->status === 'accepted' && $tour->meeting_url)
                    <p class="sk-hint">رابط مكالمة الفيديو ده لك وللمالك بس، والمكالمة على خدمة اجتماعات خارجية من غير حساب.</p>
                    <a class="sk-btn" href="{{ $tour->meeting_url }}" target="_blank" rel="noopener">ادخل مكالمة الفيديو</a>
                @endif
            </article>
        @empty
            <p class="sk-hint">لسه ما حجزتش جولة فيديو.</p>
        @endforelse

        <h2 class="sk-h2" style="margin-top:36px">ليالي الامتحانات</h2>
        @forelse ($stays as $stay)
            <article class="sk-panel" style="margin-top:14px">
                <p class="sk-mate-name">{{ $stay->property?->title }}</p>
                <p><span class="sk-ltr">{{ $stay->check_in->format('Y/m/d') }}</span>
                    لحد <span class="sk-ltr">{{ $stay->check_out->format('Y/m/d') }}</span>
                    · {{ $stay->nights }} ليلة · {{ number_format((float) $stay->total_price) }} جنيه
                    · {{ \App\Models\ShortStay::STATUS_LABELS[$stay->status] ?? $stay->status }}</p>
            </article>
        @empty
            <p class="sk-hint">لسه ما طلبتش إقامة قصيرة.</p>
        @endforelse

        <h2 class="sk-h2" style="margin-top:36px">اهتماماتي</h2>
        @forelse ($interests as $interest)
            <article class="sk-panel" style="margin-top:14px">
                <p class="sk-mate-name">{{ $interest->kindLabel() }}: {{ $interest->property?->title }}</p>
                <p>{{ \App\Models\ListingInterest::STATUS_LABELS[$interest->status] ?? $interest->status }}
                    @if ($interest->kind === 'handover' && $interest->property?->vacant_from)
                        · هتفضى <span class="sk-ltr">{{ $interest->property->vacant_from->format('Y/m/d') }}</span>
                    @endif</p>
            </article>
        @empty
            <p class="sk-hint">لسه ما سجلتش اهتمام بسرير أو شقة هتفضى.</p>
        @endforelse
    </section>
@endsection
