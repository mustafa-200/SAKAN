@extends('theme.master')

@section('title', $service->name)

@section('content')
    <div class="sk-wrap">
        <p class="sk-crumb"><a href="{{ route('theme.services') }}">خدمات المدينة</a> ← {{ $service->name }}</p>

        <div class="sk-detail">
            <div>
                <h1 class="sk-h1">{{ $service->name }}</h1>
                <p class="sk-loc" style="font-size:1.05rem;margin:8px 0 20px">
                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $service->location }}
                </p>

                @if ($service->image_path)
                    <img class="sk-gallery-main" data-sk-gallery-main src="{{ asset('storage/' . $service->image_path) }}"
                         alt="صورة {{ $service->name }}" width="1200" height="750" fetchpriority="high" title="اضغط لتكبير الصورة">
                @else
                    <div class="sk-empty"><i class="fa-solid fa-store" aria-hidden="true"></i><h3>لا توجد صورة لهذه الخدمة بعد</h3></div>
                @endif

                <section class="sk-panel">
                    <h2>عن الخدمة</h2>
                    <p style="margin:0">{{ $service->description ?: 'لا يوجد وصف مكتوب لهذه الخدمة بعد.' }}</p>
                </section>

                @if ($service->places->isNotEmpty())
                    <section class="sk-panel">
                        <h2>الأماكن المرتبطة بيها</h2>
                        <ul class="sk-tags">
                            @foreach ($service->places as $place)
                                <li>{{ $place->name }}</li>
                            @endforeach
                        </ul>
                        @foreach ($service->places->whereNotNull('description') as $place)
                            @if ($place->description)
                                <p style="margin:14px 0 0"><strong>{{ $place->name }}:</strong> {{ $place->description }}</p>
                            @endif
                        @endforeach
                    </section>
                @endif
            </div>

            <aside class="sk-aside" aria-label="ملخص الخدمة">
                @if ($service->rating)
                    <p class="sk-eyebrow" style="margin:0">التقييم المسجل</p>
                    <p class="sk-price" style="margin:4px 0"><i class="fas fa-star" aria-hidden="true" style="color:var(--sk-green)"></i> {{ number_format($service->rating, 1) }}</p>
                    <hr>
                @endif
                <div class="sk-owner">
                    <p><i class="fas fa-map-marker-alt" aria-hidden="true"></i>{{ $service->location }}</p>
                    @if ($service->places->isNotEmpty())
                        <p><i class="fas fa-map-signs" aria-hidden="true"></i>{{ $service->places->pluck('name')->join('، ') }}</p>
                    @endif
                </div>
                <a class="sk-btn sk-btn--ghost" style="margin-top:16px" href="{{ route('theme.services') }}">كل خدمات المدينة</a>
                <a class="sk-link" style="display:inline-block;margin-top:16px" href="{{ route('theme.properties') }}">← بتدور على سكن؟</a>
            </aside>
        </div>
    </div>

    <dialog class="sk-lightbox" id="sk-lightbox" aria-label="صورة مكبرة">
        <button type="button" aria-label="إغلاق">×</button>
        <img src="" alt="">
    </dialog>
@endsection
