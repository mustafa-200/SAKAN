{{-- كارت سكن: بيانات حقيقية فقط. الحالة على الصورة، والباقي وسوم صغيرة من غير زحمة --}}
@php $available = $property->is_available ?? true; @endphp
<article class="sk-card @unless ($available) is-unavailable @endunless">
    <div class="sk-card-media">
        <a href="{{ route('theme.Property-details', ['id' => $property->id]) }}" aria-label="تفاصيل {{ $property->title }}">
            @if ($property->images->first())
                <img src="{{ asset($property->images->first()->image_path) }}" alt="صورة {{ $property->title }}" loading="lazy" width="600" height="450">
                @if ($property->images->count() > 1)
                    <span class="sk-badge"><i class="fa-regular fa-images" aria-hidden="true"></i> {{ $property->images->count() }} صور</span>
                @endif
            @else
                <span class="sk-noimg"><i class="fa-solid fa-house" aria-hidden="true"></i>لا توجد صورة بعد</span>
            @endif
            <span class="sk-badge sk-badge--state {{ $available ? 'sk-badge--free' : 'sk-badge--taken' }}">
                {{ $available ? 'متاح' : 'غير متاح' }}
            </span>
        </a>
        @include('theme.partials.favorite-button')
    </div>
    <div class="sk-card-body">
        <h3><a href="{{ route('theme.Property-details', ['id' => $property->id]) }}">{{ $property->title }}</a></h3>
        <p class="sk-loc"><i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $property->location }}</p>
        @if ($property->distanceLabel())
            <p class="sk-distance"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i> {{ $property->distanceLabel() }} · {{ $property->travelLabel() }}</p>
        @endif
        @if ($property->averageRating())
            <p class="sk-rating-line"><i class="fa-solid fa-star" aria-hidden="true"></i> {{ $property->averageRating() }} من 5 <span>({{ $property->reviewsCount() }} تقييم)</span></p>
        @endif
        @include('theme.partials.property-tags')
        <ul class="sk-facts">
            <li><i class="fa-solid fa-door-open" aria-hidden="true"></i>{{ $property->rooms }} غرف</li>
            <li><i class="fa-solid fa-bath" aria-hidden="true"></i>{{ $property->bathroom }} حمّام</li>
            @if ($property->tenants)
                <li><i class="fa-solid fa-users" aria-hidden="true"></i>{{ $property->tenants }} سكان</li>
            @endif
        </ul>
        <div class="sk-card-foot">
            <span>
                <span class="sk-price">{{ number_format((float) $property->price) }} <small>جنيه</small></span>
                @if ((float) $property->deposit > 0)
                    <span class="sk-deposit">التأمين {{ number_format((float) $property->deposit) }} جنيه</span>
                @endif
            </span>
            <a class="sk-link" href="{{ route('theme.Property-details', ['id' => $property->id]) }}">التفاصيل ←</a>
        </div>
    </div>
</article>
