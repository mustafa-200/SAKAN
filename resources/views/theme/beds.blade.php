@extends('theme.master')
@section('title', 'سرير فاضي')
@section('content')
    <section class="sk-wrap" style="padding-bottom:72px">
        <div class="sk-page-head">
            <p class="sk-eyebrow">مش لازم شقة كاملة</p>
            <h1 class="sk-h1">سرير فاضي</h1>
            <p class="sk-lead">شقق ساكنة ناقصها طالب واحد. السعر اللي شايفه سعر السرير بس، ومكتوب لك مين ساكن بشكل عام من غير أسماء ولا أرقام.</p>
        </div>
        @if (session('success'))<div class="sk-alert sk-alert--ok" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="sk-alert sk-alert--err" role="alert">{{ session('error') }}</div>@endif

        <form class="sk-filters" method="GET" action="{{ route('beds.index') }}">
            <div class="sk-form-row">
                <div class="sk-field"><label for="q">المنطقة</label>
                    <input id="q" name="q" value="{{ request('q') }}" placeholder="مثلًا: شرق النيل"></div>
                <div class="sk-field"><label for="gender">شباب ولا بنات؟</label>
                    <select id="gender" name="gender">
                        <option value="">الكل</option>
                        <option value="male" @selected(request('gender') === 'male')>شباب</option>
                        <option value="female" @selected(request('gender') === 'female')>بنات</option>
                    </select></div>
                <div class="sk-field"><label for="max_price">أقصى سعر للسرير</label>
                    <input type="number" id="max_price" name="max_price" min="0" value="{{ request('max_price') }}" placeholder="1000"></div>
            </div>
            <button class="sk-btn" type="submit">دوّر</button>
        </form>

        @if ($beds->isNotEmpty())
            <div class="sk-grid sk-grid--3" style="margin-top:28px">
                @foreach ($beds as $bed)
                    <article class="sk-mate" id="bed-{{ $bed->id }}">
                        <p class="sk-mate-name">سرير في {{ $bed->property?->title }}</p>
                        <p class="sk-hint" style="margin:0">{{ $bed->property?->location }}
                            @if ($bed->property?->distanceLabel()) · {{ $bed->property->distanceLabel() }} @endif</p>
                        <p class="sk-price" style="margin:10px 0">{{ number_format((float) $bed->price) }} <small>جنيه للسرير</small></p>
                        <ul class="sk-reasons">
                            <li>{{ ['male' => 'سكن شباب', 'female' => 'سكن بنات', 'all' => 'شباب أو بنات'][$bed->gender] ?? '' }}</li>
                            <li>ساكن فيها {{ $bed->residents_count }} دلوقتي</li>
                            @if ($bed->residents_faculties)<li>كلياتهم: {{ $bed->residents_faculties }}</li>@endif
                            <li>متاح من <span class="sk-ltr">{{ $bed->available_from->format('Y/m/d') }}</span></li>
                        </ul>
                        @if ($bed->note)<p>{{ $bed->note }}</p>@endif
                        @auth
                            <form class="sk-form" method="POST" action="{{ route('beds.interest', $bed) }}">
                                @csrf
                                <div class="sk-field"><label for="phone-{{ $bed->id }}">رقم تليفونك</label>
                                    <input type="tel" dir="ltr" id="phone-{{ $bed->id }}" name="phone" required placeholder="01xxxxxxxxx"></div>
                                <button class="sk-btn" type="submit">أنا مهتم بالسرير ده</button>
                            </form>
                            @if ($bed->user_id !== auth()->id())
                                @include('theme.partials.report-form', ['type' => 'bed', 'targetId' => $bed->id, 'label' => 'بلّغ عن السرير ده'])
                            @endif
                        @else
                            <a class="sk-btn" href="{{ route('login') }}">سجّل دخولك عشان تطلب السرير</a>
                        @endauth
                    </article>
                @endforeach
            </div>
        @else
            <div class="sk-empty" style="margin-top:28px"><h3>مفيش سرير مطابق دلوقتي</h3>
                <p>جرّب توسّع السعر أو شيل المنطقة، أو شوف السكن كله.</p></div>
        @endif

        @auth
            <div class="sk-form-card" style="max-width:760px;margin-top:48px">
                <h2 class="sk-h2">عندك سرير فاضي في شقتك؟</h2>
                <p class="sk-hint">نزّله هنا، واللي مهتم هيبعت لك طلب تواصل. أسماء الساكنين وأرقامهم ما بتظهرش لحد.</p>
                <form class="sk-form" method="POST" action="{{ route('beds.store') }}">
                    @csrf
                    <div class="sk-field"><label for="property_id">الشقة</label>
                        <select id="property_id" name="property_id" required>
                            @foreach ($properties as $p)<option value="{{ $p->id }}">{{ $p->title }} — {{ $p->location }}</option>@endforeach
                        </select></div>
                    <div class="sk-form-row">
                        <div class="sk-field"><label for="price">سعر السرير</label>
                            <input type="number" id="price" name="price" required min="50"></div>
                        <div class="sk-field"><label for="bed-gender">شباب ولا بنات؟</label>
                            <select id="bed-gender" name="gender" required>
                                <option value="male">شباب</option><option value="female">بنات</option><option value="all">الكل</option>
                            </select></div>
                        <div class="sk-field"><label for="residents_count">ساكن فيها كام؟</label>
                            <input type="number" id="residents_count" name="residents_count" required min="1" max="20"></div>
                    </div>
                    <div class="sk-form-row">
                        <div class="sk-field"><label for="residents_faculties">كليات الساكنين</label>
                            <input id="residents_faculties" name="residents_faculties" maxlength="255" placeholder="مثلًا: تكنولوجيا المعلومات وتجارة"></div>
                        <div class="sk-field"><label for="available_from">متاح من</label>
                            <input type="date" id="available_from" name="available_from" required></div>
                    </div>
                    <div class="sk-field"><label for="note">ملحوظة</label>
                        <input id="note" name="note" maxlength="255" placeholder="مثلًا: غرفة اتنين ونت موجود"></div>
                    <button class="sk-btn" type="submit">انشر السرير</button>
                </form>
            </div>
        @endauth
    </section>
@endsection
