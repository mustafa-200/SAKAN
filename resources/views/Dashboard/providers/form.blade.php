@extends('Dashboard.master')
@section('title', $provider->exists ? 'تعديل مقدم خدمة' : 'مقدم خدمة جديد')
@section('headName', $provider->exists ? 'تعديل مقدم خدمة' : 'مقدم خدمة جديد')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content"><div class="container-fluid">
        <div class="card"><div class="card-body">
            @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
            <form method="POST" action="{{ $provider->exists ? route('dashboard.providers.update', $provider) : route('dashboard.providers.store') }}">
                @csrf
                @if ($provider->exists) @method('PUT') @endif
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name">اسم مقدم الخدمة</label>
                        <input id="name" name="name" class="form-control" required maxlength="150" value="{{ old('name', $provider->name) }}">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="category">نوع الخدمة</label>
                        <select id="category" name="category" class="form-control">
                            @foreach (\App\Models\ServiceProvider::CATEGORIES as $key => $label)
                                <option value="{{ $key }}" @selected(old('category', $provider->category) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="phone">تليفونه</label>
                        <input dir="ltr" id="phone" name="phone" class="form-control" required maxlength="30" value="{{ old('phone', $provider->phone) }}">
                        <small class="text-muted">للإدارة، وما بيظهرش في صفحة الطالب.</small>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="description">بيعمل إيه؟</label>
                        <textarea id="description" name="description" class="form-control" maxlength="1000">{{ old('description', $provider->description) }}</textarea>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="area">المنطقة</label>
                        <input id="area" name="area" class="form-control" maxlength="150" value="{{ old('area', $provider->area) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="price_from">السعر يبدأ من (اختياري)</label>
                        <input type="number" step="0.01" min="0" id="price_from" name="price_from" class="form-control" value="{{ old('price_from', $provider->price_from) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="service_id">نفس مكان في خدمات المدينة؟</label>
                        <select id="service_id" name="service_id" class="form-control">
                            <option value="">لا، مقدم لوحده</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" @selected((string) old('service_id', $provider->service_id) === (string) $service->id)>{{ $service->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="commission_type">اتفاق العمولة</label>
                        <select id="commission_type" name="commission_type" class="form-control">
                            <option value="percent" @selected(old('commission_type', $provider->commission_type) === 'percent')>نسبة من قيمة الشغلانة</option>
                            <option value="fixed" @selected(old('commission_type', $provider->commission_type) === 'fixed')>مبلغ ثابت لكل عميل تم</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="commission_value">النسبة أو المبلغ</label>
                        <input type="number" step="0.01" min="0" id="commission_value" name="commission_value" class="form-control" required
                               value="{{ old('commission_value', $provider->commission_value ?? 10) }}">
                        <small class="text-muted">مثلًا 10 للنسبة، أو 100 جنيه للمبلغ الثابت.</small>
                    </div>
                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" @checked(old('is_active', $provider->is_active))>
                            <label class="custom-control-label" for="is_active">شغال وبيستقبل طلبات</label>
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary">حفظ</button>
                <a href="{{ route('dashboard.providers.index') }}" class="btn btn-secondary">رجوع</a>
            </form>
        </div></div>
    </div></section>
@endsection
