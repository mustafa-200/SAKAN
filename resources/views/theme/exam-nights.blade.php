@extends('theme.master')
@section('title', 'ليالي الامتحانات')
@section('content')
    <section class="sk-wrap" style="padding-bottom:72px">
        <div class="sk-page-head">
            <p class="sk-eyebrow">أسبوع الامتحانات بس</p>
            <h1 class="sk-h1">ليالي الامتحانات</h1>
            <p class="sk-lead">بتسافر كل يوم ومحتاج سرير أيام الامتحانات بس؟ اختار تواريخك، وهنحسب لك السعر كله من الأول. الطلب للتواصل، والدفع مش إلكتروني.</p>
        </div>
        @if (session('success'))<div class="sk-alert sk-alert--ok" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="sk-alert sk-alert--err" role="alert">{{ session('error') }}</div>@endif

        <form class="sk-filters" method="GET" action="{{ route('short-stays.index') }}">
            <div class="sk-form-row">
                <div class="sk-field"><label for="check_in">من يوم</label>
                    <input type="date" id="check_in" name="check_in" value="{{ request('check_in') }}"></div>
                <div class="sk-field"><label for="check_out">لحد يوم</label>
                    <input type="date" id="check_out" name="check_out" value="{{ request('check_out') }}"></div>
                <div class="sk-field"><label for="gender">شباب ولا بنات؟</label>
                    <select id="gender" name="gender">
                        <option value="">الكل</option>
                        <option value="male" @selected(request('gender') === 'male')>شباب</option>
                        <option value="female" @selected(request('gender') === 'female')>بنات</option>
                    </select></div>
            </div>
            <button class="sk-btn" type="submit">شوف المتاح في التواريخ دي</button>
            @if ((request('check_in') || request('check_out')) && ! $datesOk)
                <p class="sk-error">اختار يوم دخول ويوم خروج بعده.</p>
            @endif
        </form>

        @if ($properties->isNotEmpty())
            <div class="sk-grid sk-grid--3" style="margin-top:28px">
                @foreach ($properties as $property)
                    <article class="sk-mate">
                        <p class="sk-mate-name"><a href="{{ route('theme.Property-details', ['id' => $property->id]) }}">{{ $property->title }}</a></p>
                        <p class="sk-hint" style="margin:0">{{ $property->location }}
                            @if ($property->distanceLabel()) · {{ $property->distanceLabel() }} @endif</p>
                        <p class="sk-price" style="margin:10px 0">{{ number_format((float) $property->nightly_price) }} <small>جنيه في الليلة</small></p>
                        <ul class="sk-reasons">
                            @if ($property->weekly_price)<li>الأسبوع بـ{{ number_format((float) $property->weekly_price) }} جنيه</li>@endif
                            @if ($datesOk)
                                <li>{{ $nights }} ليلة، الإجمالي {{ number_format(\App\Models\ShortStay::priceFor($property, $nights)) }} جنيه</li>
                            @endif
                        </ul>
                        @auth
                            <form class="sk-form" method="POST" action="{{ route('short-stays.store', $property) }}">
                                @csrf
                                <div class="sk-form-row">
                                    <div class="sk-field"><label for="in-{{ $property->id }}">الدخول</label>
                                        <input type="date" id="in-{{ $property->id }}" name="check_in" required value="{{ request('check_in') }}"></div>
                                    <div class="sk-field"><label for="out-{{ $property->id }}">الخروج</label>
                                        <input type="date" id="out-{{ $property->id }}" name="check_out" required value="{{ request('check_out') }}"></div>
                                </div>
                                <div class="sk-field"><label for="phone-{{ $property->id }}">رقم تليفونك</label>
                                    <input type="tel" dir="ltr" id="phone-{{ $property->id }}" name="phone" required placeholder="01xxxxxxxxx"></div>
                                <button class="sk-btn" type="submit">اطلب الإقامة دي</button>
                            </form>
                        @else
                            <a class="sk-btn" href="{{ route('login') }}">سجّل دخولك عشان تطلب</a>
                        @endauth
                    </article>
                @endforeach
            </div>
        @else
            <div class="sk-empty" style="margin-top:28px"><h3>مفيش إقامة قصيرة متاحة في التواريخ دي</h3>
                <p>جرّب تواريخ تانية، أو شوف السرير الفاضي والسكن كله.</p></div>
        @endif
    </section>
@endsection
