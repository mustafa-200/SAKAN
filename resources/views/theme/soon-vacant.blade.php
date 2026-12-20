@extends('theme.master')
@section('title', 'هتفضى قريب')
@section('content')
    <section class="sk-wrap" style="padding-bottom:72px">
        <div class="sk-page-head">
            <p class="sk-eyebrow">من دفعة لدفعة</p>
            <h1 class="sk-h1">هتفضى قريب</h1>
            <p class="sk-lead">شقق ساكنة دلوقتي وهتفضى في تاريخ معروف، بسعرها الحالي. سجّل اهتمامك قبل ما تنزل السوق وحد تاني ياخدها.</p>
        </div>
        @if (session('success'))<div class="sk-alert sk-alert--ok" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="sk-alert sk-alert--err" role="alert">{{ session('error') }}</div>@endif

        @if ($properties->isNotEmpty())
            <div class="sk-grid sk-grid--3" style="margin-top:28px">
                @foreach ($properties as $property)
                    <article class="sk-mate">
                        <p class="sk-mate-name"><a href="{{ route('theme.Property-details', ['id' => $property->id]) }}">{{ $property->title }}</a></p>
                        <p class="sk-hint" style="margin:0">{{ $property->location }}
                            @if ($property->distanceLabel()) · {{ $property->distanceLabel() }} @endif</p>
                        <p class="sk-price" style="margin:10px 0">{{ number_format((float) $property->price) }} <small>جنيه، سعرها الحالي</small></p>
                        <ul class="sk-reasons">
                            <li>هتفضى يوم <span class="sk-ltr">{{ $property->vacant_from->format('Y/m/d') }}</span></li>
                            <li>{{ $property->rooms }} غرف · تكفي {{ $property->tenants }}</li>
                            @if ($property->averageRating())<li>تقييمها {{ $property->averageRating() }} من 5</li>@endif
                        </ul>
                        @auth
                            <form class="sk-form" method="POST" action="{{ route('handover.interest', $property) }}">
                                @csrf
                                <div class="sk-field"><label for="phone-{{ $property->id }}">رقم تليفونك</label>
                                    <input type="tel" dir="ltr" id="phone-{{ $property->id }}" name="phone" required placeholder="01xxxxxxxxx"></div>
                                <button class="sk-btn" type="submit">سجّل اهتمامي قبل السوق</button>
                            </form>
                        @else
                            <a class="sk-btn" href="{{ route('login') }}">سجّل دخولك عشان تحجز اهتمامك</a>
                        @endauth
                    </article>
                @endforeach
            </div>
        @else
            <div class="sk-empty" style="margin-top:28px"><h3>لسه مفيش شقة معلن إنها هتفضى</h3>
                <p>أول ما طالب أو مالك يعلن تاريخ فضيان شقته هتظهر هنا.</p></div>
        @endif
    </section>
@endsection
