{{-- تقييمات الطلبة: واحد لكل طالب، والمتوسط من البيانات الحقيقية بس --}}
@php $myReview = auth()->check() ? $property->reviews->firstWhere('user_id', auth()->id()) : null; @endphp
<section class="sk-panel" id="reviews" aria-label="تقييمات الطلبة">
    <h2>تقييمات الطلبة</h2>

    @if ($property->averageRating())
        <p class="sk-rating-line sk-rating-line--big">
            <i class="fa-solid fa-star" aria-hidden="true"></i>
            {{ $property->averageRating() }} من 5
            <span>من {{ $property->reviewsCount() }} تقييم</span>
        </p>
    @else
        <p class="sk-hint">لسه محدش قيّم السكن ده. لو سكنت فيه أو شفته، تقييمك هيساعد اللي جاي بعدك.</p>
    @endif

    @foreach ($property->reviews as $review)
        <article class="sk-review">
            <p class="sk-review-head">
                <x-user-avatar :user="$review->user" :size="36" />
                <b>{{ $review->user?->name ?? 'طالب' }}</b>
                <span class="sk-stars" aria-label="{{ $review->rating }} من 5">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="{{ $i <= $review->rating ? 'fa-solid' : 'fa-regular' }} fa-star" aria-hidden="true"></i>
                    @endfor
                </span>
                <span class="sk-hint">{{ $review->created_at->locale('ar')->translatedFormat('j F Y') }}</span>
            </p>
            @if ($review->comment)<p style="margin:0">{{ $review->comment }}</p>@endif
            @auth
                @if ($review->user_id === auth()->id() || auth()->user()->role === 'admin')
                    <form method="POST" action="{{ route('reviews.destroy', $review) }}"
                          onsubmit="return confirm('تشيل التقييم ده؟')">
                        @csrf @method('DELETE')
                        <button class="sk-link sk-link--danger" type="submit">شيل التقييم</button>
                    </form>
                @endif
                @if ($review->user_id !== auth()->id())
                    @include('theme.partials.report-form', ['type' => 'review', 'targetId' => $review->id, 'label' => 'بلّغ عن التقييم ده'])
                @endif
            @endauth
        </article>
    @endforeach

    @auth
        <form class="sk-form" method="POST" action="{{ route('reviews.store', $property) }}" style="margin-top:20px">
            @csrf
            <div class="sk-field">
                <label for="review-rating">{{ $myReview ? 'عدّل تقييمك' : 'تقييمك للسكن' }}</label>
                <select id="review-rating" name="rating" required>
                    @foreach ([5 => 'ممتاز', 4 => 'كويس جدًا', 3 => 'مقبول', 2 => 'ضعيف', 1 => 'وحش'] as $value => $label)
                        <option value="{{ $value }}" @selected((int) old('rating', $myReview?->rating ?? 5) === $value)>{{ $value }} — {{ $label }}</option>
                    @endforeach
                </select>
                @error('rating')<p class="sk-error">{{ $message }}</p>@enderror
            </div>
            <div class="sk-field">
                <label for="review-comment">كلمة عن تجربتك <span class="sk-hint">(اختياري)</span></label>
                <textarea id="review-comment" name="comment" maxlength="1000"
                          placeholder="مثلًا: الشقة نضيفة وقريبة من المواصلات، والمالك محترم.">{{ old('comment', $myReview?->comment) }}</textarea>
                @error('comment')<p class="sk-error">{{ $message }}</p>@enderror
            </div>
            <button class="sk-btn sk-btn--ghost" type="submit">{{ $myReview ? 'حفظ التعديل' : 'ابعت التقييم' }}</button>
        </form>
    @else
        <p style="margin:16px 0 0"><a class="sk-link" href="{{ route('login') }}">سجل دخولك</a> عشان تقيّم السكن.</p>
    @endauth
</section>
