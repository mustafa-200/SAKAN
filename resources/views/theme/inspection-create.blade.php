@extends('theme.master')

@section('title', 'معاينة موثقة')

@section('content')
    <section class="sk-wrap" style="padding-bottom:56px">
        <p class="sk-crumb">
            <a href="{{ route('theme.Property-details', $property->id) }}">{{ $property->title }}</a>
            ← معاينة موثقة
        </p>
        <div class="sk-page-head">
            <p class="sk-eyebrow">اختيارية</p>
            <h1 class="sk-h1">نعاين الشقة مكانك</h1>
            <p class="sk-lead">لو انت في بلدك ومش قادر تيجي، حد من فريق سكني يروح يشوف الشقة بنفسه ويرفع لك تقريرًا بصور وملاحظات، ويقولك الشقة مطابقة للمعروض ولا فيها ملاحظات.</p>
        </div>

        <div class="sk-detail">
            <section class="sk-panel" style="margin:0">
                <h2>الشقة</h2>
                <p style="margin:0 0 6px"><b>{{ $property->title }}</b></p>
                <p class="sk-loc">{{ $property->location }}</p>
                <p class="sk-price" style="margin-top:10px">{{ number_format((float) $property->price) }} <small>جنيه</small></p>

                <hr>
                <h2>سعر المعاينة</h2>
                <p class="sk-price">{{ number_format($fee) }} <small>جنيه للشقة الواحدة</small></p>
                <p>المعاينة اختيارية تمامًا. تقدر تكلم المالك وتروح تشوف الشقة بنفسك ببلاش، والسكن على سكني للطالب والمالك ببلاش.</p>
                <p>الدفع بيتم بره الموقع لحد ما تتوصل بوابة دفع. بعد ما تبعت الطلب هنكلمك نرتب المعاد وطريقة الدفع، ومفيش دفع هنا في الصفحة دي.</p>
                <p class="sk-hint">التقرير وصف للي اتشاف يوم المعاينة، ومش ضمان لحالة الشقة بعد كده ولا اتفاق مع المالك.</p>
            </section>

            <section class="sk-panel" style="margin:0">
                <h2>اطلب المعاينة</h2>
                @if ($errors->any())
                    <div class="sk-alert sk-alert--err" role="alert">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('inspections.store', $property) }}" style="display:grid;gap:14px">
                    @csrf
                    <div class="sk-field">
                        <label for="phone">رقم تليفونك</label>
                        <input type="tel" dir="ltr" id="phone" name="phone"
                               value="{{ old('phone', auth()->user()->phone) }}" placeholder="01xxxxxxxxx" required>
                    </div>
                    <div class="sk-field">
                        <label for="notes">عايزنا نركز على إيه؟ <span class="sk-hint">(اختياري)</span></label>
                        <textarea id="notes" name="notes" maxlength="1000"
                                  placeholder="مثلًا: الميه والنت والشارع بالليل، وصور الحمام والمطبخ.">{{ old('notes') }}</textarea>
                    </div>
                    <button class="sk-btn" type="submit">ابعت طلب المعاينة</button>
                    <p class="sk-hint" style="margin:0">ده طلب معاينة بـ{{ number_format($fee) }} جنيه، والدفع بره الموقع بعد ما نكلمك.</p>
                </form>
            </section>
        </div>
    </section>
@endsection
