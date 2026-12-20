@extends('theme.master')

@section('title', 'معايناتي الموثقة')

@section('content')
    <section class="sk-wrap" style="padding-bottom:56px">
        <div class="sk-page-head">
            <p class="sk-eyebrow">حسابي</p>
            <h1 class="sk-h1">معايناتي الموثقة</h1>
            <p class="sk-lead">طلبات المعاينة بتاعتك انت بس، والتقرير لما يجهز هيظهر هنا.</p>
        </div>

        <section class="sk-panel" style="margin-top:24px">
            @forelse ($inspections as $inspection)
                <div class="sk-row">
                    <div>
                        <b><a class="sk-link" href="{{ route('inspections.show', $inspection) }}">{{ $inspection->property->title }}</a></b>
                        <p class="sk-hint">
                            {{ $inspection->property->location }} ·
                            {{ number_format((float) $inspection->fee) }} جنيه
                            @if ($inspection->resultLabel()) · {{ $inspection->resultLabel() }} @endif
                        </p>
                    </div>
                    <span class="sk-state">{{ $inspection->statusLabel() }}</span>
                </div>
            @empty
                <p style="margin:0">لسه ما طلبتش معاينة. هتلاقي زرارها في صفحة أي شقة.</p>
            @endforelse
        </section>
    </section>
@endsection
