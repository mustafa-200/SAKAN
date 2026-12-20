{{-- بلاغ عن شقة أو سرير أو تقييم، في نفس مكان المحتوى.
     مقفول في سطر واحد وبيتفتح بالدوس، من غير جافاسكريبت.
     المتغيرات: النوع ورقم المحتوى ونص السطر. --}}
@php
    $reportBag = $errors->getBag('report_'.$type.'_'.$targetId);
    $reportKey = $type.'-'.$targetId;
@endphp
@auth
    <details class="sk-report" @if ($reportBag->any()) open @endif>
        <summary><i class="fa-regular fa-flag" aria-hidden="true"></i> {{ $label }}</summary>
        <form class="sk-form" method="POST" action="{{ route('reports.store', [$type, $targetId]) }}">
            @csrf
            <div class="sk-field">
                <label for="report-reason-{{ $reportKey }}">سبب البلاغ</label>
                <select id="report-reason-{{ $reportKey }}" name="reason" required>
                    <option value="">اختار السبب</option>
                    @foreach (\App\Models\ContentReport::REASONS as $value => $reason)
                        <option value="{{ $value }}" @selected(old('reason') === $value && $reportBag->any())>{{ $reason }}</option>
                    @endforeach
                </select>
                @if ($reportBag->has('reason'))<p class="sk-error">{{ $reportBag->first('reason') }}</p>@endif
            </div>
            <div class="sk-field">
                <label for="report-details-{{ $reportKey }}">تفاصيل تساعد الإدارة <span class="sk-hint">(اختياري)</span></label>
                <textarea id="report-details-{{ $reportKey }}" name="details" maxlength="1000"
                          placeholder="مثلًا: الصور من شقة تانية، والسعر اللي اتقال لي في التليفون غير المكتوب.">{{ $reportBag->any() ? old('details') : '' }}</textarea>
                @if ($reportBag->has('details'))<p class="sk-error">{{ $reportBag->first('details') }}</p>@endif
            </div>
            <p class="sk-hint" style="margin:0">البلاغ بيروح لإدارة سكني بس، واسمك ما بيظهرش لصاحب المحتوى.</p>
            <button class="sk-btn sk-btn--ghost" type="submit">ابعت البلاغ</button>
        </form>
    </details>
@else
    @if (! empty($guestHint))
        <p class="sk-hint" style="margin-top:14px">
            شفت حاجة غلط هنا؟
            <a class="sk-link" href="{{ route('login') }}">سجل دخولك وبلّغ الإدارة</a>
        </p>
    @endif
@endauth
