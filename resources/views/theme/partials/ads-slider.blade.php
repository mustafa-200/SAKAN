{{-- إعلانات شغالة بس، ومكتوب إنها إعلان. مفيش إعلانات يعني القسم مش موجود أصلًا --}}
@if (($ads ?? collect())->isNotEmpty())
    <section class="sk-section sk-ads-section" aria-label="إعلانات وعروض الطلبة">
        <div class="sk-wrap">
            <div class="sk-section-head">
                <div>
                    <p class="sk-eyebrow">إعلانات</p>
                    <h2 class="sk-h2">عروض الطلبة حوالين الجامعة</h2>
                </div>
                <a class="sk-link" href="{{ route('offers.index') }}">كل عروض الطلبة ←</a>
            </div>

            <div class="sk-ads" data-sk-ads>
                @foreach ($ads as $ad)
                    <article class="sk-ad @if ($loop->first) is-active @endif" data-sk-ad
                             @unless ($loop->first) hidden @endunless>
                        @if ($ad->image_path)
                            <img src="{{ asset('storage/'.$ad->image_path) }}" alt="إعلان {{ $ad->business_name }}"
                                 width="900" height="500" @unless ($loop->first) loading="lazy" @endunless>
                        @else
                            <div class="sk-ad-noimg"><i class="fa-solid fa-store" aria-hidden="true"></i></div>
                        @endif
                        <div class="sk-ad-body">
                            <span class="sk-ad-label">إعلان · عرض طلبة</span>
                            <h3>{{ $ad->business_name }}</h3>
                            <p>{{ $ad->offer_text }}</p>
                            @if ($ad->student_discount)
                                <p class="sk-ad-discount">{{ $ad->student_discount }}</p>
                            @endif
                            <p class="sk-hint">
                                العرض لحد
                                <span class="sk-ltr">{{ $ad->ends_on->format('Y/m/d') }}</span>
                            </p>
                            @if ($ad->link_url || $ad->phone)
                                <a class="sk-btn" href="{{ route('ads.click', $ad) }}"
                                   @if ($ad->link_url) target="_blank" rel="noopener sponsored" @endif>
                                    {{ $ad->link_url ? 'شوف العرض' : 'كلّمهم' }}
                                </a>
                            @endif
                            @if ($ad->phone)
                                <p class="sk-ltr sk-ad-phone">{{ $ad->phone }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach

                @if ($ads->count() > 1)
                    <div class="sk-ads-controls">
                        <button type="button" data-sk-ad-prev aria-label="الإعلان اللي قبله">›</button>
                        <div class="sk-ads-dots">
                            @foreach ($ads as $ad)
                                <button type="button" data-sk-ad-dot="{{ $loop->index }}"
                                        @class(['is-active' => $loop->first])
                                        aria-label="إعلان {{ $loop->iteration }}: {{ $ad->business_name }}"></button>
                            @endforeach
                        </div>
                        <button type="button" data-sk-ad-next aria-label="الإعلان اللي بعده">‹</button>
                    </div>
                @endif
            </div>
            <p class="sk-hint">دي إعلانات محلات ومطاعم، وسكني مش طرف في البيع. السكن نفسه للطالب والمالك ببلاش.</p>
        </div>
    </section>

    @push('scripts')
        <script>
        (function () {
            var box = document.querySelector('[data-sk-ads]');
            if (!box) return;
            var slides = box.querySelectorAll('[data-sk-ad]');
            var dots = box.querySelectorAll('[data-sk-ad-dot]');
            if (slides.length < 2) return;
            var i = 0, timer = null;
            function show(n) {
                i = (n + slides.length) % slides.length;
                slides.forEach(function (s, k) { s.hidden = k !== i; s.classList.toggle('is-active', k === i); });
                dots.forEach(function (d, k) { d.classList.toggle('is-active', k === i); });
            }
            function start() { stop(); timer = setInterval(function () { show(i + 1); }, 5000); }
            function stop() { if (timer) clearInterval(timer); }
            box.querySelector('[data-sk-ad-next]').addEventListener('click', function () { show(i + 1); start(); });
            box.querySelector('[data-sk-ad-prev]').addEventListener('click', function () { show(i - 1); start(); });
            dots.forEach(function (d, k) { d.addEventListener('click', function () { show(k); start(); }); });
            box.addEventListener('mouseenter', stop);
            box.addEventListener('mouseleave', start);
            box.addEventListener('focusin', stop);
            start();
        })();
        </script>
    @endpush
@endif
