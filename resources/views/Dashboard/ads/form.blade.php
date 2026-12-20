@extends('Dashboard.master')
@section('title', $ad->exists ? 'تعديل إعلان' : 'إعلان جديد')
@section('headName', $ad->exists ? 'تعديل إعلان' : 'إعلان جديد')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content"><div class="container-fluid">
        <div class="card"><div class="card-body">
            @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
            <form method="POST" enctype="multipart/form-data"
                  action="{{ $ad->exists ? route('dashboard.ads.update', $ad) : route('dashboard.ads.store') }}">
                @csrf
                @if ($ad->exists) @method('PUT') @endif
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="business_name">اسم المحل أو المطعم</label>
                        <input id="business_name" name="business_name" class="form-control" required maxlength="150"
                               value="{{ old('business_name', $ad->business_name) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="student_discount">خصم الطلبة (لو موجود)</label>
                        <input id="student_discount" name="student_discount" class="form-control" maxlength="100"
                               placeholder="مثلًا: خصم 20% بكارنيه الجامعة" value="{{ old('student_discount', $ad->student_discount) }}">
                    </div>
                    <div class="col-12 mb-3">
                        <label for="offer_text">نص العرض</label>
                        <input id="offer_text" name="offer_text" class="form-control" required maxlength="255"
                               value="{{ old('offer_text', $ad->offer_text) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="image">صورة الإعلان</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">صورة عريضة أحسن للسلايدر، لحد 3 ميجا.</small>
                        @if ($ad->image_path)
                            <div class="mt-2"><img src="{{ asset('storage/'.$ad->image_path) }}" alt="" style="max-width:260px;border-radius:6px"></div>
                        @endif
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="starts_on">يبدأ يوم</label>
                        <input type="date" id="starts_on" name="starts_on" class="form-control" required
                               value="{{ old('starts_on', $ad->starts_on?->format('Y-m-d') ?? now()->toDateString()) }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="ends_on">يخلص يوم</label>
                        <input type="date" id="ends_on" name="ends_on" class="form-control" required
                               value="{{ old('ends_on', $ad->ends_on?->format('Y-m-d') ?? now()->addMonth()->toDateString()) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="link_url">رابط العرض (اختياري)</label>
                        <input type="url" dir="ltr" id="link_url" name="link_url" class="form-control" maxlength="500"
                               placeholder="https://example.com" value="{{ old('link_url', $ad->link_url) }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="phone">تليفون المحل (اختياري)</label>
                        <input dir="ltr" id="phone" name="phone" class="form-control" maxlength="30"
                               value="{{ old('phone', $ad->phone) }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="sort_order">الترتيب في السلايدر</label>
                        <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" max="999"
                               value="{{ old('sort_order', $ad->sort_order ?? 0) }}">
                        <small class="text-muted">الأصغر يظهر الأول.</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="agreed_amount">قيمة الإعلان المتفق عليها بالجنيه</label>
                        <input type="number" step="0.01" min="0" id="agreed_amount" name="agreed_amount" class="form-control"
                               value="{{ old('agreed_amount', $ad->agreed_amount) }}">
                        <small class="text-muted">محاسبة بس، والتحصيل بره الموقع.</small>
                    </div>
                    <div class="col-md-3 mb-3 d-flex align-items-end">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                                   @checked(old('is_active', $ad->is_active))>
                            <label class="custom-control-label" for="is_active">الإعلان مشغّل</label>
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary">حفظ</button>
                <a href="{{ route('dashboard.ads.index') }}" class="btn btn-secondary">رجوع</a>
            </form>
        </div></div>
    </div></section>
@endsection
