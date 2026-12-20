@extends('Dashboard.master')
@section('title', 'البلاغات والمراجعة')
@section('headName', 'البلاغات والمراجعة')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content">
        <div class="container-fluid">

            <div class="card" id="reports">
                <div class="card-header">
                    <h3 class="card-title">بلاغات الطلبة</h3>
                    <div class="card-tools sk-filter-links">
                        <a href="{{ route('dashboard.reports.index') }}" @class(['active' => ! $status])>الكل</a>
                        @foreach (\App\Models\ContentReport::STATUSES as $value => $label)
                            <a href="{{ route('dashboard.reports.index', ['status' => $value]) }}"
                               @class(['active' => $status === $value])>{{ $label }}@if ($value === 'new' && $newReportsCount) ({{ $newReportsCount }})@endif</a>
                        @endforeach
                    </div>
                </div>
                <div class="card-body">
                    <p class="text-muted">البلاغ ما بيخفيش حاجة لوحده. إنت اللي بتحسم: تخفي المحتوى من الموقع من غير ما يتمسح، أو ترفض البلاغ وتسيبه ظاهر. صاحب البلاغ بيوصله إشعار في الحالتين، واسمه ما بيظهرش لصاحب المحتوى.</p>

                    @forelse ($reports as $report)
                        @php $target = $report->target(); @endphp
                        <article class="sk-mod">
                            <div class="sk-mod__main">
                                <p class="sk-mod__top">
                                    <span class="sk-badge sk-badge--user">{{ $report->typeLabel() }}</span>
                                    <span class="sk-badge sk-badge--{{ $report->status === 'new' ? 'pending' : ($report->status === 'hidden' ? 'rejected' : 'replied') }}">{{ $report->statusLabel() }}</span>
                                    <span class="sk-mod__date" dir="ltr">{{ $report->created_at->format('Y/m/d') }}</span>
                                </p>
                                <h4>{{ $report->describeTarget() }}</h4>
                                <p class="sk-mod__reason">السبب: {{ $report->reasonLabel() }}</p>
                                @if ($report->details)
                                    <p class="sk-mod__details">{{ $report->details }}</p>
                                @endif
                                <p class="sk-hint">
                                    بلاغ من {{ $report->reporter?->name ?? 'حساب اتمسح' }}
                                    @if ($report->reviewed_at)
                                        · اتراجع يوم <span dir="ltr">{{ $report->reviewed_at->format('Y/m/d') }}</span>
                                        @if ($report->reviewer) بواسطة {{ $report->reviewer->name }} @endif
                                    @endif
                                </p>
                                @if ($target && $report->reportable_type === 'property' && ! $target->isHidden())
                                    <p class="sk-hint"><a href="{{ route('theme.Property-details', $target->id) }}" target="_blank" rel="noopener">شوف الشقة زي ما الطالب شايفها</a></p>
                                @elseif ($target && $report->reportable_type === 'bed' && ! $target->isHidden())
                                    <p class="sk-hint"><a href="{{ route('beds.index') }}#bed-{{ $target->id }}" target="_blank" rel="noopener">شوف السرير في صفحة الأسرة</a></p>
                                @elseif ($target && $report->reportable_type === 'review' && ! $target->isHidden() && $target->property && ! $target->property->isHidden())
                                    <p class="sk-hint"><a href="{{ route('theme.Property-details', $target->property_id) }}#reviews" target="_blank" rel="noopener">شوف التقييم في صفحة الشقة</a></p>
                                @endif
                            </div>

                            <div class="sk-mod__actions">
                                @if ($target && \App\Models\ContentReport::isHidden($target))
                                    <form method="POST" action="{{ route('dashboard.reports.update', $report) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="action" value="restore">
                                        <button class="btn btn-primary btn-sm" type="submit">رجّع المحتوى</button>
                                    </form>
                                @elseif ($target)
                                    <form method="POST" action="{{ route('dashboard.reports.update', $report) }}"
                                          onsubmit="return confirm('المحتوى هيختفي من الموقع من غير ما يتمسح، وتقدر ترجّعه. تمام؟')">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="action" value="hide">
                                        <button class="btn btn-danger btn-sm" type="submit">اخفي المحتوى</button>
                                    </form>
                                    @if ($report->status === 'new')
                                        <form method="POST" action="{{ route('dashboard.reports.update', $report) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="reject">
                                            <button class="btn btn-secondary btn-sm" type="submit">ارفض البلاغ</button>
                                        </form>
                                    @endif
                                @else
                                    <span class="sk-hint">المحتوى اتمسح، مفيش إجراء.</span>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p class="sk-mod-empty">
                            {{ $status ? 'مفيش بلاغات بالحالة دي.' : 'مفيش بلاغات بعد. لما طالب يبلّغ عن شقة أو سرير أو تقييم هتلاقيه هنا.' }}
                        </p>
                    @endforelse
                </div>
            </div>

            <div class="card" id="beds-review">
                <div class="card-header"><h3 class="card-title">أسرة مستنية مراجعة ({{ $beds->count() }})</h3></div>
                <div class="card-body">
                    <p class="text-muted">السرير بيظهر للطلبة على طول أول ما يتنشر، وبيستنى هنا بصّة منك بعدين. علّم إنه اتراجع لو تمام، أو اخفيه لو فيه مشكلة.</p>
                    @forelse ($beds as $bed)
                        <article class="sk-mod">
                            <div class="sk-mod__main">
                                <h4>سرير في {{ $bed->property?->title }} بـ{{ number_format((float) $bed->price) }} جنيه</h4>
                                <p class="sk-hint">
                                    {{ $bed->property?->location }} · ساكن فيها {{ $bed->residents_count }}
                                    @if ($bed->residents_faculties) · {{ $bed->residents_faculties }} @endif
                                    · نزّله {{ $bed->poster?->name ?? 'حساب اتمسح' }}
                                    · <span dir="ltr">{{ $bed->created_at->format('Y/m/d') }}</span>
                                </p>
                                @if ($bed->note)<p class="sk-mod__details">{{ $bed->note }}</p>@endif
                            </div>
                            <div class="sk-mod__actions">
                                @include('Dashboard.partials.moderation-actions', ['type' => 'bed', 'id' => $bed->id, 'mode' => 'review'])
                            </div>
                        </article>
                    @empty
                        <p class="sk-mod-empty">مفيش سرير مستني مراجعة.</p>
                    @endforelse
                </div>
            </div>

            <div class="card" id="reviews-review">
                <div class="card-header"><h3 class="card-title">تقييمات مستنية مراجعة ({{ $reviews->count() }})</h3></div>
                <div class="card-body">
                    <p class="text-muted">التقييم بيظهر على طول وبيتحسب في متوسط الشقة، وبيستنى هنا بصّة منك بعدين. لو خفيته بيختفي من العرض ومن المتوسط.</p>
                    @forelse ($reviews as $review)
                        <article class="sk-mod">
                            <div class="sk-mod__main">
                                <h4>{{ $review->rating }} من 5 على {{ $review->property?->title }}</h4>
                                @if ($review->comment)<p class="sk-mod__details">{{ $review->comment }}</p>@endif
                                <p class="sk-hint">
                                    {{ $review->user?->name ?? 'حساب اتمسح' }}
                                    · <span dir="ltr">{{ $review->created_at->format('Y/m/d') }}</span>
                                </p>
                            </div>
                            <div class="sk-mod__actions">
                                @include('Dashboard.partials.moderation-actions', ['type' => 'review', 'id' => $review->id, 'mode' => 'review'])
                            </div>
                        </article>
                    @empty
                        <p class="sk-mod-empty">مفيش تقييم مستني مراجعة.</p>
                    @endforelse
                </div>
            </div>

            <div class="card" id="hidden-content">
                <div class="card-header"><h3 class="card-title">المحتوى المخفي</h3></div>
                <div class="card-body">
                    <p class="text-muted">المخفي مش ظاهر للطالب ولا للمساعد، بس موجود زي ما هو والمالك والطلبات القديمة شايفينه. الترجيع بيرجّعه الموقع على طول.</p>

                    @if ($hiddenProperties->isEmpty() && $hiddenBeds->isEmpty() && $hiddenReviews->isEmpty())
                        <p class="sk-mod-empty">مفيش حاجة مخفية دلوقتي.</p>
                    @endif

                    @foreach ($hiddenProperties as $property)
                        <article class="sk-mod">
                            <div class="sk-mod__main">
                                <p class="sk-mod__top"><span class="sk-badge sk-badge--user">شقة</span></p>
                                <h4>{{ $property->title }} — {{ $property->location }}</h4>
                                <p class="sk-hint">
                                    المالك: {{ $property->owner?->name ?? 'مش متسجل' }}
                                    · اتخفت يوم <span dir="ltr">{{ $property->hidden_at->format('Y/m/d') }}</span>
                                    · <a href="{{ route('dashboard.properties.edit', $property->id) }}">افتحها في اللوحة</a>
                                </p>
                            </div>
                            <div class="sk-mod__actions">
                                @include('Dashboard.partials.moderation-actions', ['type' => 'property', 'id' => $property->id, 'mode' => 'restore'])
                            </div>
                        </article>
                    @endforeach

                    @foreach ($hiddenBeds as $bed)
                        <article class="sk-mod">
                            <div class="sk-mod__main">
                                <p class="sk-mod__top"><span class="sk-badge sk-badge--user">سرير فاضي</span></p>
                                <h4>سرير في {{ $bed->property?->title }} بـ{{ number_format((float) $bed->price) }} جنيه</h4>
                                <p class="sk-hint">اتخفى يوم <span dir="ltr">{{ $bed->hidden_at->format('Y/m/d') }}</span></p>
                            </div>
                            <div class="sk-mod__actions">
                                @include('Dashboard.partials.moderation-actions', ['type' => 'bed', 'id' => $bed->id, 'mode' => 'restore'])
                            </div>
                        </article>
                    @endforeach

                    @foreach ($hiddenReviews as $review)
                        <article class="sk-mod">
                            <div class="sk-mod__main">
                                <p class="sk-mod__top"><span class="sk-badge sk-badge--user">تقييم</span></p>
                                <h4>{{ $review->rating }} من 5 على {{ $review->property?->title }}</h4>
                                @if ($review->comment)<p class="sk-mod__details">{{ $review->comment }}</p>@endif
                                <p class="sk-hint">اتخفى يوم <span dir="ltr">{{ $review->hidden_at->format('Y/m/d') }}</span></p>
                            </div>
                            <div class="sk-mod__actions">
                                @include('Dashboard.partials.moderation-actions', ['type' => 'review', 'id' => $review->id, 'mode' => 'restore'])
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

        </div>
    </section>
@endsection
