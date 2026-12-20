<article class="sk-card">
    <a class="sk-card-media" href="{{ route('theme.service-details', $service->id) }}" aria-label="تفاصيل {{ $service->name }}">
        @if ($service->image_path)
            <img src="{{ asset('storage/' . $service->image_path) }}" alt="صورة {{ $service->name }}" loading="lazy" width="600" height="450">
        @else
            <span class="sk-noimg"><i class="fa-solid fa-store" aria-hidden="true"></i>لا توجد صورة بعد</span>
        @endif
        @if ($service->rating)
            <span class="sk-badge"><i class="fas fa-star" aria-hidden="true"></i> {{ number_format($service->rating, 1) }}</span>
        @endif
    </a>
    <div class="sk-card-body">
        <h3><a href="{{ route('theme.service-details', $service->id) }}">{{ $service->name }}</a></h3>
        <p class="sk-loc"><i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $service->location }}</p>
        @if ($service->description)
            <p class="sk-desc">{{ $service->description }}</p>
        @endif
        @if ($service->places->isNotEmpty())
            <ul class="sk-tags">
                @foreach ($service->places as $place)
                    <li>{{ $place->name }}</li>
                @endforeach
            </ul>
        @endif
        <div class="sk-card-foot">
            <a class="sk-link" href="{{ route('theme.service-details', $service->id) }}">عرض التفاصيل ←</a>
        </div>
    </div>
</article>
