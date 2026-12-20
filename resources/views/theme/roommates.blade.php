@extends('theme.master')

@section('title', 'دور على شريك سكن')

@section('content')
    <section class="sk-wrap" style="padding-bottom:72px">
        <div class="sk-page-head">
            <p class="sk-eyebrow">السكن أحلى بصحبة كويسة</p>
            <h1 class="sk-h1">دور على شريك سكن</h1>
            <p class="sk-lead">قول كليتك وميزانيتك والمنطقة اللي بتدور فيها، وهنقترح لك طلبة قريبين منك. ملفك اختياري، وتقدر تخفيه أو تمسحه في أي وقت، ورقمك ما بيظهرش لحد إلا لو إنت اخترت.</p>
        </div>

        @if (session('success'))
            <div class="sk-alert sk-alert--ok" role="status">{{ session('success') }}</div>
        @endif

        @if ($profile)
            <h2 class="sk-h2" style="margin:8px 0 16px">اقتراحات قريبة منك</h2>
            @if ($suggestions->isNotEmpty())
                <div class="sk-grid sk-grid--3" style="margin-bottom:40px">
                    @foreach ($suggestions as $other)
                        <article class="sk-mate">
                            <p class="sk-mate-name sk-person"><x-user-avatar :user="$other->user" :size="44" /> <span>{{ $other->user?->name }}</span></p>
                            <p class="sk-hint" style="margin:0">{{ $other->faculty }}@if ($other->area) · بيدور في {{ $other->area }} @endif</p>
                            <p class="sk-price" style="margin:8px 0">{{ number_format($other->budget) }} <small>جنيه ميزانية</small></p>
                            @if ($other->bio)<p style="margin:0 0 10px">{{ $other->bio }}</p>@endif
                            <ul class="sk-reasons">
                                @foreach ($other->match_reasons as $reason)
                                    <li><i class="fa-solid fa-check" aria-hidden="true"></i> {{ $reason }}</li>
                                @endforeach
                            </ul>
                            @if ($other->visiblePhone())
                                <a class="sk-btn" href="tel:{{ $other->visiblePhone() }}">
                                    <i class="fas fa-phone" aria-hidden="true"></i> <span class="sk-ltr">{{ $other->visiblePhone() }}</span>
                                </a>
                            @else
                                <p class="sk-hint" style="margin:0">مش مظهر وسيلة تواصل. سيب ملفك ظاهر وهو يقدر يكلمك لو إنت مظهر رقمك.</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="sk-empty" style="margin-bottom:40px">
                    <i class="fa-solid fa-users" aria-hidden="true"></i>
                    <h3>لسه مفيش شريك قريب منك</h3>
                    <p>سيب ملفك ظاهر، وكل ما طلبة جداد يسجلوا هيظهروا هنا لو قريبين من ميزانيتك.</p>
                </div>
            @endif
        @endif

        <div class="sk-form-card" style="max-width:760px">
            <h2 class="sk-h2" style="margin-bottom:6px">{{ $profile ? 'ملفك' : 'اعمل ملفك الأول' }}</h2>
            <p class="sk-hint" style="margin-top:0">الملفات بيشوفها المسجلين على سكني بس، ومش بتظهر للزائر.</p>

            <form class="sk-form" method="POST" action="{{ route('roommates.store') }}">
                @csrf
                @if ($errors->any())
                    <div class="sk-alert sk-alert--err" role="alert" style="margin:0">راجع البيانات اللي تحت وحاول تاني.</div>
                @endif
                <div class="sk-form-row">
                    <div class="sk-field">
                        <label for="mate-gender">سكن شباب ولا بنات؟</label>
                        <select id="mate-gender" name="gender" required>
                            <option value="male" @selected(old('gender', $profile?->gender) === 'male')>شباب</option>
                            <option value="female" @selected(old('gender', $profile?->gender) === 'female')>بنات</option>
                        </select>
                    </div>
                    <div class="sk-field">
                        <label for="mate-faculty">الكلية أو التخصص</label>
                        <input id="mate-faculty" name="faculty" required maxlength="120"
                               value="{{ old('faculty', $profile?->faculty) }}" placeholder="مثلًا: تكنولوجيا المعلومات">
                        @error('faculty')<p class="sk-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="sk-form-row">
                    <div class="sk-field">
                        <label for="mate-budget">ميزانيتك بالجنيه</label>
                        <input type="number" id="mate-budget" name="budget" required min="200" max="50000" step="50"
                               value="{{ old('budget', $profile?->budget) }}" placeholder="1500">
                        @error('budget')<p class="sk-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="sk-field">
                        <label for="mate-area">المنطقة اللي بتفضلها <span class="sk-hint">(اختياري)</span></label>
                        <input id="mate-area" name="area" maxlength="120"
                               value="{{ old('area', $profile?->area) }}" placeholder="مثلًا: شرق النيل">
                    </div>
                </div>
                <div class="sk-field">
                    <label for="mate-bio">نبذة قصيرة عنك <span class="sk-hint">(اختياري)</span></label>
                    <textarea id="mate-bio" name="bio" maxlength="500"
                              placeholder="مثلًا: سنة تالتة، بحب الهدوء وقت المذاكرة وبسافر البلد في الإجازات.">{{ old('bio', $profile?->bio) }}</textarea>
                </div>
                <label class="sk-check">
                    <input type="checkbox" name="smoking" value="1" @checked(old('smoking', $profile?->smoking))>
                    أنا مدخن
                </label>
                <label class="sk-check">
                    <input type="checkbox" name="prefers_quiet" value="1" @checked(old('prefers_quiet', $profile?->prefers_quiet))>
                    بفضل الهدوء
                </label>
                <label class="sk-check">
                    <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $profile ? $profile->is_visible : true))>
                    ملفي ظاهر للطلبة المسجلين
                </label>
                <div class="sk-form-row">
                    <label class="sk-check">
                        <input type="checkbox" name="show_contact" value="1" @checked(old('show_contact', $profile?->show_contact))>
                        أظهر رقم تليفوني للشركاء المقترحين
                    </label>
                    <div class="sk-field">
                        <label for="mate-phone">رقم التواصل</label>
                        <input type="tel" id="mate-phone" name="contact_phone" dir="ltr" inputmode="tel"
                               value="{{ old('contact_phone', $profile?->contact_phone) }}" placeholder="01xxxxxxxxx">
                        @error('contact_phone')<p class="sk-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <p class="sk-hint" style="margin:0">لو ما علمتش على إظهار الرقم، الرقم مش هيتخزن أصلًا. وبريدك ما بيظهرش لحد أبدًا.</p>
                <button class="sk-btn" type="submit">{{ $profile ? 'حفظ ملفي' : 'اعمل ملفي وشوف الاقتراحات' }}</button>
            </form>

            @if ($profile)
                <form method="POST" action="{{ route('roommates.destroy') }}" style="margin-top:16px"
                      onsubmit="return confirm('تمسح ملف شريك السكن خالص؟')">
                    @csrf @method('DELETE')
                    <button class="sk-link sk-link--danger" type="submit">امسح ملفي</button>
                </form>
            @endif
        </div>
    </section>
@endsection
