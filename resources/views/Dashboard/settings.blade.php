@extends('Dashboard.master')
@section('title', 'إعدادات الموقع')
@section('headName', 'إعدادات الموقع')
@section('pageName', 'لوحة التحكم')

@section('styles')
    @include('Dashboard.property.partials.map-styles')
@endsection

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="card sk-form-card">
                <div class="card-header"><h3 class="card-title">بيانات سكني والجامعة</h3></div>
                <div class="card-body">
                    <p class="text-muted">
                        اللي تحفظه هنا بيشتغل في الموقع كله على طول: الفوتر وصفحة التواصل وسعر المعاينة وحساب المسافة.
                        @unless ($savedBefore)
                            القيم اللي شايفها دلوقتي هي اللي الموقع بدأ بيها، وأول حفظ من هنا هو اللي هيبقى المعتمد.
                        @endunless
                    </p>

                    <form method="POST" action="{{ route('dashboard.settings.update') }}">
                        @csrf
                        @method('PUT')

                        <fieldset class="sk-fieldset">
                            <legend>تواصل الطلبة مع سكني</legend>
                            <div class="sk-grid-2">
                                <div class="form-group">
                                    <label for="phone">رقم تليفون سكني <span class="sk-req">*</span></label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                        id="phone" name="phone" dir="ltr" required
                                        value="{{ old('phone', $phone) }}" placeholder="01012345678">
                                    <small class="sk-hint">موبايل مصري، وبيظهر في الفوتر وصفحة التواصل.</small>
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label for="email">بريد سكني <span class="sk-req">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" dir="ltr" required
                                        value="{{ old('email', $email) }}">
                                    <small class="sk-hint">بيظهر في الفوتر وصفحة التواصل والرئيسية.</small>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="sk-fieldset">
                            <legend>المعاينة الموثقة</legend>
                            <div class="sk-grid-2">
                                <div class="form-group">
                                    <label for="inspection_fee">سعر المعاينة بالجنيه <span class="sk-req">*</span></label>
                                    <input type="number" class="form-control @error('inspection_fee') is-invalid @enderror"
                                        id="inspection_fee" name="inspection_fee" required min="1" step="1"
                                        value="{{ old('inspection_fee', rtrim(rtrim(number_format((float) $inspectionFee, 2, '.', ''), '0'), '.')) }}">
                                    <small class="sk-hint">الطلبات الجديدة بس. كل طلب قديم مثبّت بسعر يوم ما اتبعت.</small>
                                    @error('inspection_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="sk-fieldset">
                            <legend>الجامعة اللي المسافة بتتحسب منها</legend>
                            <div class="form-group">
                                <label for="university_name">اسم الجامعة <span class="sk-req">*</span></label>
                                <input type="text" class="form-control @error('university_name') is-invalid @enderror"
                                    id="university_name" name="university_name" required maxlength="255"
                                    value="{{ old('university_name', $university['name']) }}">
                                @error('university_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <p class="sk-map-help">دوس على الخريطة عند مدخل الجامعة اللي الطلبة بيستخدموه، أو حرّك العلامة لحد ما توصل له.</p>
                            <div id="property-map" class="sk-map" aria-label="خريطة اختيار مكان الجامعة"></div>
                            <p id="property-map-fallback" class="sk-map-fallback" hidden>
                                الخريطة مش متاحة دلوقتي. اكتب الإحداثيات بإيدك تحت وكمل عادي.
                            </p>

                            <div class="sk-grid-2" style="margin-top:16px">
                                <div class="form-group">
                                    <label for="latitude">خط العرض <span class="sk-req">*</span></label>
                                    <input type="number" class="form-control @error('university_latitude') is-invalid @enderror"
                                        id="latitude" name="university_latitude" required
                                        value="{{ old('university_latitude', $university['latitude']) }}"
                                        min="-90" max="90" step="any" inputmode="decimal">
                                    @error('university_latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label for="longitude">خط الطول <span class="sk-req">*</span></label>
                                    <input type="number" class="form-control @error('university_longitude') is-invalid @enderror"
                                        id="longitude" name="university_longitude" required
                                        value="{{ old('university_longitude', $university['longitude']) }}"
                                        min="-180" max="180" step="any" inputmode="decimal">
                                    @error('university_longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <small class="sk-hint">تغيير النقطة دي بيغيّر مسافة كل شقة عن الجامعة وترتيب الأقرب، فحرّكها بس لو المدخل الحقيقي في حتة تانية.</small>
                        </fieldset>

                        <div class="sk-actions">
                            <button type="submit" class="btn btn-primary">حفظ الإعدادات</button>
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">رجوع للوحة</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    @include('Dashboard.property.partials.map-script')
@endsection
