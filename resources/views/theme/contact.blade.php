@extends('theme.master')

@section('title', 'تواصل معنا')

@section('content')
    <section class="sk-wrap" style="padding-bottom:72px">
        <div class="sk-page-head" style="margin-bottom:28px">
            <p class="sk-eyebrow">إحنا هنا نساعدك</p>
            <h1 class="sk-h1">تواصل معنا</h1>
            <p class="sk-lead">بتدور على سكن في منطقة معينة، أو عندك سكن عايز تعرضه، أو سؤال عن خدمة؟ ابعت لنا وهنرد في أقرب وقت.</p>
        </div>

        <div class="sk-contact">
            <div class="sk-form-card">
                @include('theme.partials.contact-form')
            </div>
            <aside class="sk-info-card">
                <h2>بياناتنا المباشرة</h2>
                <ul>
                    @include('theme.partials.site-phone')
                    <li><i class="fas fa-envelope" aria-hidden="true"></i><a class="sk-ltr" href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></li>
                    <li><i class="fas fa-location-dot" aria-hidden="true"></i>بني سويف، مصر</li>
                </ul>
                <hr style="border:0;border-top:1px solid #dde1e7;margin:24px 0">
                <p style="margin:0;color:#5b6470">عايز تكلم مالك سكن معين؟ بياناته موجودة في صفحة السكن نفسه.</p>
                <a class="sk-btn sk-btn--alt" style="margin-top:16px" href="{{ route('theme.properties') }}">تصفح السكن</a>
            </aside>
        </div>
    </section>
@endsection
