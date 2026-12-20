{{-- روابط صفحات بسيطة بشكل الموقع، بدل الشكل الافتراضي اللي مش من هويته --}}
@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        // نافذة صغيرة حوالين الصفحة الحالية، مع أول وآخر صفحة دايمًا
        $pages = collect(range(max(1, $current - 2), min($last, $current + 2)))
            ->merge([1, $last])->unique()->sort()->values();
    @endphp
    <nav class="sk-pages" aria-label="صفحات السكن">
        @if ($paginator->onFirstPage())
            <span class="is-off" aria-hidden="true">السابق</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">السابق</a>
        @endif

        @foreach ($pages as $page)
            @if ($loop->index && $page > $pages[$loop->index - 1] + 1)
                <span class="is-off" aria-hidden="true">…</span>
            @endif
            @if ($page === $current)
                <span class="is-current" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $paginator->url($page) }}" aria-label="صفحة {{ $page }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">التالي</a>
        @else
            <span class="is-off" aria-hidden="true">التالي</span>
        @endif
    </nav>
@endif
