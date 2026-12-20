@extends('theme.master')

@section('title', 'خدمات بعد السكن')

@section('content')
    <section class="sk-wrap" style="padding-bottom:56px">
        <div class="sk-page-head">
            <p class="sk-eyebrow">بعد ما تسكن</p>
            <h1 class="sk-h1">خدمات بعد السكن</h1>
            <p class="sk-lead">نقل وتنظيف ونت وصيانة وأكل من مقدمي خدمة سكني يعرفهم. اطلب من هنا وهنوصّل طلبك، وانت بتدفع لمقدم الخدمة مباشرة بعد ما تتفقوا. الطلب من سكني ببلاش.</p>
        </div>

        @if (session('success'))
            <div class="sk-alert sk-alert--ok" role="status" style="margin-top:20px">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="sk-alert sk-alert--err" role="alert" style="margin-top:20px">راجع بيانات طلبك: {{ $errors->first() }}</div>
        @endif

        <nav class="sk-chips" aria-label="أنواع الخدمات">
            <a href="{{ route('home-services.index') }}" @class(['active' => ! request('category')])>الكل</a>
            @foreach (\App\Models\ServiceProvider::CATEGORIES as $key => $label)
                <a href="{{ route('home-services.index', ['category' => $key]) }}"
                   @class(['active' => request('category') === $key])>{{ $label }}</a>
            @endforeach
        </nav>

        @if ($providers->isNotEmpty())
            <div class="sk-grid sk-grid--3">
                @foreach ($providers as $provider)
                    <article class="sk-card">
                        <div class="sk-card-body">
                            <span class="sk-ad-label">{{ $provider->categoryLabel() }}</span>
                            <h3>{{ $provider->name }}</h3>
                            @if ($provider->area)
                                <p class="sk-loc"><i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $provider->area }}</p>
                            @endif
                            @if ($provider->description)
                                <p style="margin:0">{{ $provider->description }}</p>
                            @endif
                            @if ($provider->price_from)
                                <p class="sk-price">يبدأ من {{ number_format((float) $provider->price_from) }} <small>جنيه</small></p>
                                <p class="sk-hint">السعر النهائي حسب الشغلانة، واتفق عليه قبل ما تبدأ.</p>
                            @endif

                            <div class="sk-card-foot" style="display:block">
                                @auth
                                    <details class="sk-order">
                                        <summary class="sk-btn">اطلب الخدمة دي</summary>
                                        <form method="POST" action="{{ route('home-services.store', $provider) }}" style="display:grid;gap:12px;margin-top:14px">
                                            @csrf
                                            <div class="sk-field">
                                                <label for="phone-{{ $provider->id }}">رقم تليفونك</label>
                                                <input type="tel" dir="ltr" id="phone-{{ $provider->id }}" name="phone"
                                                       value="{{ old('phone', auth()->user()->phone) }}" placeholder="01xxxxxxxxx" required>
                                            </div>
                                            <div class="sk-field">
                                                <label for="date-{{ $provider->id }}">اليوم اللي يناسبك <span class="sk-hint">(اختياري)</span></label>
                                                <input type="date" id="date-{{ $provider->id }}" name="preferred_date" min="{{ now()->toDateString() }}">
                                            </div>
                                            <div class="sk-field">
                                                <label for="details-{{ $provider->id }}">محتاج إيه بالظبط؟</label>
                                                <textarea id="details-{{ $provider->id }}" name="details" maxlength="1000" required
                                                          placeholder="مثلًا: نقل أوضة من شرق النيل للشيماء يوم الخميس."></textarea>
                                            </div>
                                            <button class="sk-btn" type="submit">ابعت الطلب</button>
                                            <p class="sk-hint">رقمك وتفاصيل طلبك بيوصلوا لمقدم الخدمة ده بس، عشان يكلمك في طلبك.</p>
                                        </form>
                                    </details>
                                @else
                                    <a class="sk-btn" href="{{ route('login') }}">سجل دخولك واطلب</a>
                                @endauth
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="sk-empty">
                <h3>مفيش مقدم خدمة في النوع ده دلوقتي</h3>
                <p>شوف باقي الخدمات، أو كلّمنا وهنساعدك توصل لحد.</p>
                <a class="sk-btn" href="{{ route('home-services.index') }}">كل الخدمات</a>
            </div>
        @endif

        @auth
            <section class="sk-panel" style="margin-top:32px" aria-label="طلبات الخدمة بتاعتي">
                <h2>طلبات الخدمة بتاعتي</h2>
                @forelse ($myRequests as $req)
                    <div class="sk-row">
                        <div>
                            <b>{{ $req->provider->name }}</b>
                            <p class="sk-hint">{{ $req->provider->categoryLabel() }} · {{ $req->details }}</p>
                        </div>
                        <span class="sk-state">{{ $req->statusLabel() }}</span>
                    </div>
                @empty
                    <p style="margin:0">لسه ما طلبتش خدمة. أول طلب هيظهر هنا بحالته.</p>
                @endforelse
            </section>
        @endauth
    </section>
@endsection
