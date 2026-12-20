@extends('theme.master')
@section('title', 'إدارة الطلبات الجديدة')
@section('content')
    <section class="sk-wrap" style="padding-bottom:72px">
        <div class="sk-page-head">
            <p class="sk-eyebrow">إدارة</p>
            <h1 class="sk-h1">الجولات والإقامات والاهتمامات</h1>
            <p class="sk-lead">اقبل أو ارفض، والطالب هيوصله إشعار على طول.</p>
        </div>
        @if (session('success'))<div class="sk-alert sk-alert--ok" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="sk-alert sk-alert--err" role="alert">{{ session('error') }}</div>@endif

        @php
            $groups = [
                ['tour', 'جولات الفيديو', $tours, \App\Models\VideoTour::STATUS_LABELS],
                ['stay', 'ليالي الامتحانات', $stays, \App\Models\ShortStay::STATUS_LABELS],
                ['interest', 'الأسرة والشقق اللي هتفضى', $interests, \App\Models\ListingInterest::STATUS_LABELS],
            ];
        @endphp
        @foreach ($groups as [$type, $title, $items, $labels])
            <h2 class="sk-h2" style="margin-top:36px">{{ $title }}</h2>
            @forelse ($items as $item)
                <article class="sk-panel" style="margin-top:14px">
                    <p class="sk-mate-name">{{ $item->property?->title }} — {{ $item->user?->name }}</p>
                    <p class="sk-hint" style="margin:0">
                        @if ($type === 'tour') المعاد <span class="sk-ltr">{{ $item->scheduled_at->format('Y/m/d H:i') }}</span>
                        @elseif ($type === 'stay') <span class="sk-ltr">{{ $item->check_in->format('Y/m/d') }}</span> لحد <span class="sk-ltr">{{ $item->check_out->format('Y/m/d') }}</span> · {{ $item->nights }} ليلة · {{ number_format((float) $item->total_price) }} جنيه · <span class="sk-ltr">{{ $item->phone }}</span>
                        @else {{ $item->kindLabel() }} · <span class="sk-ltr">{{ $item->phone }}</span> @endif
                    </p>
                    @if ($type === 'tour' && $item->status === 'accepted' && $item->meeting_url)
                        <p style="margin-top:10px"><a class="sk-btn sk-btn--alt" href="{{ $item->meeting_url }}" target="_blank" rel="noopener">رابط مكالمة الفيديو</a></p>
                    @endif
                    <form method="POST" action="{{ route('manage.extra.update', [$type, $item->id]) }}" style="margin-top:12px">
                        @csrf @method('PATCH')
                        <select name="status" aria-label="الحالة">
                            @foreach ($labels as $value => $text)
                                <option value="{{ $value }}" @selected($item->status === $value)>{{ $text }}</option>
                            @endforeach
                        </select>
                        <button class="sk-btn" type="submit">حفظ الحالة</button>
                    </form>
                </article>
            @empty
                <p class="sk-hint">مفيش طلبات هنا دلوقتي.</p>
            @endforelse
        @endforeach
    </section>
@endsection
