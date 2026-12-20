{{--
    زرار المفضلة.
    الصفحة بتحسب أرقام مفضلة المستخدم مرة واحدة وتبعتها،
    عشان كل كارت ما يسألش قاعدة البيانات لوحده.
    الزائر بيروح لتسجيل الدخول.
--}}
@php
    $wide = !empty($wide);
    $isFavorite = auth()->check()
        && in_array($property->id, array_map('intval', $favoriteIds ?? []), true);
@endphp
@if (Route::has('favorites.toggle'))
    @auth
        <form class="sk-fav @if ($wide) sk-fav--wide @endif" method="POST"
              action="{{ route('favorites.toggle', $property) }}">
            @csrf
            <button type="submit" @class(['is-fav' => $isFavorite])
                    aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                    aria-label="{{ $isFavorite ? 'شيل ' . $property->title . ' من المفضلة' : 'ضيف ' . $property->title . ' للمفضلة' }}"
                    title="{{ $isFavorite ? 'في مفضلتك' : 'ضيفه للمفضلة' }}">
                <i class="{{ $isFavorite ? 'fa-solid' : 'fa-regular' }} fa-heart" aria-hidden="true"></i>
                @if ($wide)
                    <span>{{ $isFavorite ? 'في مفضلتي' : 'ضيفه للمفضلة' }}</span>
                @endif
            </button>
        </form>
    @else
        <span class="sk-fav @if ($wide) sk-fav--wide @endif">
            <a href="{{ route('login') }}" title="سجل دخولك عشان تحفظ السكن في مفضلتك"
               aria-label="سجل دخولك عشان تضيف {{ $property->title }} للمفضلة">
                <i class="fa-regular fa-heart" aria-hidden="true"></i>
                @if ($wide)
                    <span>ضيفه للمفضلة</span>
                @endif
            </a>
        </span>
    @endauth
@endif
