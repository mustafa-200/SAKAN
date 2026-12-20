@extends('theme.master')

@section('title', $property->title)
@section('body-class', $property->owner && $property->owner->phone ? 'sk-has-bar' : '')

@php
    $available = $property->is_available ?? true;
    $hasPlace = is_numeric($property->latitude) && is_numeric($property->longitude)
        && !((float) $property->latitude === 0.0 && (float) $property->longitude === 0.0);
    $favoriteIds = auth()->check() && method_exists(auth()->user(), 'favorites')
        ? auth()->user()->favorites()->pluck('property_id')->all()
        : [];
@endphp

@if ($hasPlace)
    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
    @endpush
    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
        <script src="{{ asset('assets/map.js') }}"></script>
        <script>
            SakaniMap.show('property-map', @json((float) $property->latitude), @json((float) $property->longitude), @json($property->title));
        </script>
    @endpush
@endif

@section('content')
    <div class="sk-wrap">
        <p class="sk-crumb"><a href="{{ route('theme.properties') }}">السكن المتاح</a> ← {{ $property->title }}</p>

        @if (session('success') ?: session('status'))
            <div class="sk-alert sk-alert--ok" role="status" style="margin-top:20px">
                {{ session('success') ?: session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div class="sk-alert sk-alert--err" role="alert" style="margin-top:20px">
                {{ session('error') }}
            </div>
        @endif

        <div class="sk-detail">
            <div>
                <h1 class="sk-h1">{{ $property->title }}</h1>
                <p class="sk-loc" style="font-size:1.05rem;margin:8px 0 12px">
                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $property->location }}
                </p>
                <div class="sk-detail-tags">
                    @include('theme.partials.property-tags', ['withState' => true])
                </div>

                @unless ($available)
                    <p class="sk-notice">السكن ده غير متاح حاليًا، فمش هتقدر تبعت طلب عليه دلوقتي. شوف سكن تاني متاح، أو احفظه في مفضلتك وارجع له بعدين.</p>
                @endunless

                @if ($property->images->isNotEmpty())
                    <img class="sk-gallery-main" data-sk-gallery-main
                         src="{{ asset($property->images->first()->image_path) }}"
                         alt="صورة {{ $property->title }}" width="1200" height="750" fetchpriority="high"
                         title="اضغط لتكبير الصورة">
                    @if ($property->images->count() > 1)
                        <div class="sk-thumbs" aria-label="صور السكن">
                            @foreach ($property->images as $image)
                                <button type="button" data-sk-thumb data-src="{{ asset($image->image_path) }}"
                                        data-alt="صورة {{ $loop->iteration }} من {{ $property->title }}"
                                        aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                        aria-label="عرض الصورة {{ $loop->iteration }}">
                                    <img src="{{ asset($image->image_path) }}" alt="" loading="lazy" width="208" height="156">
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="sk-empty"><i class="fa-solid fa-house" aria-hidden="true"></i><h3>لا توجد صور لهذا السكن بعد</h3><p>كلّم المالك واطلب منه الصور.</p></div>
                @endif

                <section class="sk-panel">
                    <h2>تفاصيل السكن</h2>
                    <ul class="sk-factgrid">
                        <li><i class="fa-solid fa-door-open" aria-hidden="true"></i><b>{{ $property->rooms }}</b><span>غرف</span></li>
                        <li><i class="fa-solid fa-bath" aria-hidden="true"></i><b>{{ $property->bathroom }}</b><span>حمّام</span></li>
                        @if ($property->tenants)
                            <li><i class="fa-solid fa-users" aria-hidden="true"></i><b>{{ $property->tenants }}</b><span>عدد السكان</span></li>
                        @endif
                        @if ((float) $property->deposit > 0)
                            <li><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><b>{{ number_format((float) $property->deposit) }} جنيه</b><span>التأمين</span></li>
                        @endif
                        <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i><b>{{ $property->location }}</b><span>المكان</span></li>
                    </ul>
                </section>

                <section class="sk-panel">
                    <h2>وصف السكن</h2>
                    <p style="margin:0">{{ $property->description ?: 'لا يوجد وصف مكتوب لهذا السكن بعد — اسأل المالك عن التفاصيل اللي تهمك.' }}</p>
                </section>

                <section class="sk-panel" aria-label="مكان السكن">
                    <h2>المكان</h2>
                    @if ($hasPlace)
                        <div class="sk-map" id="property-map" role="img"
                             aria-label="خريطة مكان {{ $property->title }} في {{ $property->location }}"></div>
                        <div class="sk-map-actions">
                            <a class="sk-btn sk-btn--alt" target="_blank" rel="noopener"
                               href="{{ 'https://www.google.com/maps/dir/?api=1&destination=' . $property->latitude . ',' . $property->longitude }}">
                                <i class="fa-solid fa-route" aria-hidden="true"></i> الاتجاهات للسكن
                            </a>
                            <p><i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $property->location }}</p>
                        </div>
                        <p class="sk-distance sk-distance--big">
                            <i class="fa-solid fa-graduation-cap" aria-hidden="true"></i>
                            {{ $property->distanceLabel() }} · {{ $property->travelLabel() }}
                        </p>
                        <p class="sk-hint">المسافة خط مستقيم من مكان الشقة ل{{ config('site.university.name') }}، فهي تقريبية والطريق الفعلي أطول شوية.</p>
                    @else
                        <p style="margin:0">
                            <i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $property->location }}
                        </p>
                        <p class="sk-hint">مكان السكن ده مش متسجل على الخريطة بعد. اسأل المالك عن أقرب علامة معروفة قبل ما تروح.</p>
                    @endif
                </section>

                @include('theme.partials.reviews')

                {{-- البلاغ في عمود المحتوى مش الشريط الجانبي الثابت،
                     عشان نموذجه ما يبقاش بره الشاشة لما يتفتح --}}
                <section class="sk-panel" aria-label="بلاغ عن الشقة">
                    <h2>شفت حاجة غلط في الإعلان ده؟</h2>
                    <p class="sk-hint">صور مش هي، أو سعر مختلف، أو الشقة مش متاحة أصلًا. بلاغك بيروح لإدارة سكني تراجعه، واسمك ما بيظهرش للمالك.</p>
                    @include('theme.partials.report-form', ['type' => 'property', 'targetId' => $property->id, 'label' => 'بلّغ عن الشقة دي', 'guestHint' => true])
                </section>

                @if ($available && Route::has('booking-requests.store'))
                    <section class="sk-panel sk-booking" id="booking" aria-label="طلب تواصل">
                        <h2>اطلب السكن ده</h2>
                        <p class="sk-hint">ابعت رقمك ومالك السكن هيتواصل معاك عشان تتفقوا. الطلب ده للتواصل بس، ومش حجز مؤكد.</p>

                        @auth
                            <form class="sk-form" method="POST" data-sk-once
                                  action="{{ route('booking-requests.store', $property) }}">
                                @csrf
                                @if ($errors->any())
                                    <div class="sk-alert sk-alert--err" role="alert" style="margin:0">
                                        راجع البيانات اللي تحت وحاول تاني.
                                    </div>
                                @endif
                                <div class="sk-form-row">
                                    <div class="sk-field">
                                        <label for="booking-phone">رقم تليفونك</label>
                                        <input type="tel" id="booking-phone" name="phone" dir="ltr"
                                               value="{{ old('phone', auth()->user()->phone) }}"
                                               autocomplete="tel" inputmode="tel" placeholder="01xxxxxxxxx" required
                                               @class(['is-invalid' => $errors->has('phone')])
                                               @error('phone') aria-describedby="err-booking-phone" aria-invalid="true" @enderror>
                                        @error('phone')<p class="sk-error" id="err-booking-phone">{{ $message }}</p>@enderror
                                    </div>
                                    <div class="sk-field">
                                        <label for="booking-date">تاريخ الدخول اللي يناسبك <span class="sk-hint">(اختياري)</span></label>
                                        <input type="date" id="booking-date" name="move_in_date"
                                               value="{{ old('move_in_date') }}" min="{{ now()->toDateString() }}"
                                               @class(['is-invalid' => $errors->has('move_in_date')])
                                               @error('move_in_date') aria-describedby="err-booking-date" aria-invalid="true" @enderror>
                                        @error('move_in_date')<p class="sk-error" id="err-booking-date">{{ $message }}</p>@enderror
                                    </div>
                                </div>
                                <div class="sk-field">
                                    <label for="booking-message">رسالة للمالك <span class="sk-hint">(اختياري)</span></label>
                                    <textarea id="booking-message" name="message" maxlength="1000"
                                              placeholder="مثلًا: أنا طالب في سنة تانية وبدور على سكن من أول الشهر."
                                              @class(['is-invalid' => $errors->has('message')])
                                              @error('message') aria-describedby="err-booking-message" aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                                    @error('message')<p class="sk-error" id="err-booking-message">{{ $message }}</p>@enderror
                                </div>
                                <button class="sk-btn" type="submit">إرسال الطلب</button>
                                @if (Route::has('booking-requests.index'))
                                    <p class="sk-hint" style="margin:0">
                                        هتلاقي حالة طلبك في
                                        <a class="sk-link" href="{{ route('booking-requests.index') }}">طلباتي</a>
                                    </p>
                                @endif
                            </form>
                        @else
                            <p style="margin:0 0 16px">سجل دخولك الأول عشان تبعت طلبك وتتابع حالته من حسابك.</p>
                            <a class="sk-btn" href="{{ route('login') }}">تسجيل الدخول</a>
                            <a class="sk-btn sk-btn--ghost" href="{{ route('register') }}">حساب جديد</a>
                        @endauth
                    </section>
                @endif
            </div>

            <aside class="sk-aside" aria-label="السعر وبيانات المالك">
                <p class="sk-eyebrow" style="margin:0">السعر المعروض</p>
                <p class="sk-price" style="margin:4px 0">{{ number_format((float) $property->price) }} <small>جنيه</small></p>
                @if ((float) $property->deposit > 0)
                    <p class="sk-hint">التأمين {{ number_format((float) $property->deposit) }} جنيه</p>
                @endif
                <p class="sk-hint">اتأكد من المالك من مدة السعر وما يشمله قبل الاتفاق.</p>
                <div style="margin-top:16px">
                    @include('theme.partials.favorite-button', ['wide' => true])
                </div>
                <hr>
                @if ($property->owner)
                    <div class="sk-owner">
                        <h2 style="font-size:1.1rem;margin:0 0 8px">بيانات المالك</h2>
                        <p><i class="fas fa-user" aria-hidden="true"></i>{{ $property->owner->name }}</p>
                        @if ($property->owner->address)
                            <p><i class="fas fa-map-marker-alt" aria-hidden="true"></i>{{ $property->owner->address }}</p>
                        @endif
                        @if ($property->owner->phone)
                            <p><i class="fas fa-phone" aria-hidden="true"></i><span class="sk-ltr">{{ $property->owner->phone }}</span></p>
                        @endif
                    </div>
                    @if ($property->owner->phone)
                        <a class="sk-btn" style="margin-top:16px" href="tel:{{ $property->owner->phone }}">
                            <i class="fas fa-phone" aria-hidden="true"></i> اتصل بالمالك
                        </a>
                    @endif
                @else
                    <p>بيانات مالك السكن ده مش متسجلة بعد. كلّمنا وهنساعدك توصل له.</p>
                    <a class="sk-btn" href="{{ route('theme.contact') }}">تواصل مع سكني</a>
                @endif
                <hr>
                <div style="display:grid;gap:10px">
                    <a class="sk-btn sk-btn--alt" href="{{ route('video-tours.create', $property) }}">شوفها من بلدك بمكالمة فيديو</a>
                    <a class="sk-btn sk-btn--ghost" href="{{ route('parents.show', $property->id) }}">صفحة الأهالي والأمان</a>
                    @auth
                        <a class="sk-btn sk-btn--alt" href="{{ route('inspections.create', $property) }}">معاينة موثقة اختيارية بـ{{ number_format((float) config('site.inspection_fee')) }} جنيه</a>
                    @else
                        <a class="sk-btn sk-btn--alt" href="{{ route('login') }}">معاينة موثقة اختيارية بـ{{ number_format((float) config('site.inspection_fee')) }} جنيه</a>
                    @endauth
                    <p class="sk-hint" style="margin:0">حد من فريق سكني يعاينها مكانك ويرفع تقريرًا. اختيارية، والدفع بره الموقع.</p>
                    @if ($property->nightly_price)
                        <a class="sk-btn sk-btn--ghost" href="{{ route('short-stays.index') }}">متاحة ليالي الامتحانات بـ{{ number_format((float) $property->nightly_price) }} جنيه لليلة</a>
                    @endif
                    @if ($property->vacant_from && $property->vacant_from->gte(today()))
                        <p class="sk-hint" style="margin:0">هتفضى يوم <span class="sk-ltr">{{ $property->vacant_from->format('Y/m/d') }}</span>، وسجل اهتمامك من صفحة هتفضى قريب.</p>
                    @endif
                </div>
                <a class="sk-link" style="display:inline-block;margin-top:16px" href="{{ route('theme.properties') }}">← شوف سكن تاني</a>
            </aside>
        </div>
    </div>

    @if ($property->owner && $property->owner->phone)
        <div class="sk-mobilebar">
            <span class="sk-price">{{ number_format((float) $property->price) }} <small>جنيه</small></span>
            <a class="sk-btn" href="tel:{{ $property->owner->phone }}"><i class="fas fa-phone" aria-hidden="true"></i> اتصل بالمالك</a>
        </div>
    @endif

    <dialog class="sk-lightbox" id="sk-lightbox" aria-label="صورة مكبرة">
        <button type="button" aria-label="إغلاق">×</button>
        <img src="" alt="">
    </dialog>
@endsection
