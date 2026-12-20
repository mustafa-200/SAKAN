{{-- فلترة الطلبات بالحالة، الكنترولر بيقرأ status من الرابط.
     المتغيرات: $filterRoute · $statuses --}}
<nav class="sk-filter" aria-label="فلترة الطلبات بالحالة">
    <a href="{{ route($filterRoute) }}"
        class="{{ request('status') ? '' : 'is-active' }}"
        @if (!request('status')) aria-current="page" @endif>كل الطلبات</a>
    @foreach ($statuses as $value => $label)
        <a href="{{ route($filterRoute, ['status' => $value]) }}"
            class="{{ request('status') === $value ? 'is-active' : '' }}"
            @if (request('status') === $value) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</nav>
