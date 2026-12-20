@extends('theme.master')

@section('title', 'تقرير المعاينة')

@section('content')
    <section class="sk-wrap" style="padding-bottom:56px">
        <p class="sk-crumb"><a href="{{ route('inspections.index') }}">معايناتي</a> ← {{ $inspection->property->title }}</p>

        @if (session('success'))
            <div class="sk-alert sk-alert--ok" role="status" style="margin-top:20px">{{ session('success') }}</div>
        @endif

        <div class="sk-page-head">
            <p class="sk-eyebrow">معاينة موثقة اختيارية</p>
            <h1 class="sk-h1">{{ $inspection->property->title }}</h1>
            <p class="sk-lead">{{ $inspection->property->location }}</p>
        </div>

        <section class="sk-panel" style="margin-top:24px">
            <div class="sk-row">
                <div>
                    <b>حالة الطلب</b>
                    <p class="sk-hint">سعر المعاينة {{ number_format((float) $inspection->fee) }} جنيه، والدفع بره الموقع.</p>
                </div>
                <span class="sk-state">{{ $inspection->statusLabel() }}</span>
            </div>
            @if ($inspection->notes)
                <p><b>انت طلبت نركز على:</b></p>
                <p style="margin:0">{{ $inspection->notes }}</p>
            @endif
        </section>

        @if ($inspection->status === 'done')
            <section class="sk-panel">
                <h2>نتيجة المعاينة</h2>
                <p class="sk-result">{{ $inspection->resultLabel() }}</p>
                @if ($inspection->reported_at)
                    <p class="sk-hint">
                        التقرير اترفع يوم
                        <span class="sk-ltr">{{ $inspection->reported_at->format('Y/m/d') }}</span>
                    </p>
                @endif
                @if ($inspection->report_notes)
                    <p style="white-space:pre-line">{{ $inspection->report_notes }}</p>
                @endif
                @if ($inspection->report_images)
                    <div class="sk-report-images">
                        @foreach ($inspection->report_images as $i => $path)
                            <img src="{{ route('inspections.image', [$inspection, $i]) }}"
                                 alt="صورة {{ $i + 1 }} من معاينة {{ $inspection->property->title }}" loading="lazy">
                        @endforeach
                    </div>
                @endif
                <p class="sk-hint">التقرير ده ليك انت بس، وهو وصف للي اتشاف يوم المعاينة. الاتفاق النهائي مع المالك.</p>
                <a class="sk-btn sk-btn--alt" href="{{ route('theme.Property-details', $inspection->property->id) }}">ارجع لصفحة الشقة</a>
            </section>
        @elseif ($inspection->status === 'cancelled')
            <section class="sk-panel"><p style="margin:0">الطلب ده اتلغى. لو ده غلط، كلّمنا.</p></section>
        @else
            <section class="sk-panel">
                <h2>التقرير لسه</h2>
                <p style="margin:0">هنكلمك على رقمك نرتب المعاد والدفع بره الموقع، وأول ما المعاينة تخلص التقرير هيظهر هنا وهيوصلك إشعار في الموقع.</p>
            </section>
        @endif
    </section>
@endsection
