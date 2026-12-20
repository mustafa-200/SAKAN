@extends('theme.master')
@section('title', 'شوفها من بلدك')
@section('content')
    <section class="sk-wrap" style="padding-bottom:72px">
        <div class="sk-page-head">
            <p class="sk-eyebrow">من غير ما تسافر</p>
            <h1 class="sk-h1">شوفها من بلدك</h1>
            <p class="sk-lead">احجز معاد مكالمة فيديو تمشي فيها في {{ $property->title }} مباشرة وتسأل اللي انت عايزه.</p>
        </div>
        @if (session('success'))<div class="sk-alert sk-alert--ok" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="sk-alert sk-alert--err" role="alert">{{ session('error') }}</div>@endif

        <div class="sk-form-card" style="max-width:680px">
            <p class="sk-hint" style="margin-top:0">لو المالك قبل المعاد، هيتولد رابط مكالمة فيديو مجاني يظهر لك وله بس. المكالمة نفسها على خدمة اجتماعات خارجية بتتفتح من الرابط، مش فيديو مدمج جوه سكني، ومش محتاجة حساب.</p>
            <form class="sk-form" method="POST" action="{{ route('video-tours.store', $property) }}">
                @csrf
                <div class="sk-field"><label for="scheduled_at">المعاد اللي يناسبك</label>
                    <input type="datetime-local" id="scheduled_at" name="scheduled_at" required value="{{ old('scheduled_at') }}">
                    @error('scheduled_at')<p class="sk-error">{{ $message }}</p>@enderror</div>
                <div class="sk-field"><label for="message">عايز تشوف إيه بالظبط؟</label>
                    <textarea id="message" name="message" maxlength="1000" placeholder="مثلًا: الغرف والحمام والشارع قدام العمارة.">{{ old('message') }}</textarea></div>
                <button class="sk-btn" type="submit">ابعت طلب الجولة</button>
            </form>
        </div>
    </section>
@endsection
