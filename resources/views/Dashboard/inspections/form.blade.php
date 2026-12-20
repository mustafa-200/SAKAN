@extends('Dashboard.master')
@section('title', 'إدارة معاينة')
@section('headName', 'إدارة معاينة موثقة')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content"><div class="container-fluid">
        <div class="card"><div class="card-body">
            <h4>{{ $inspection->property->title }}</h4>
            <p class="text-muted">
                {{ $inspection->property->location }} · الطالب {{ $inspection->user->name }} ·
                <span dir="ltr">{{ $inspection->phone }}</span> · {{ number_format((float) $inspection->fee) }} جنيه بره الموقع
                @if ($inspection->property->owner)
                    <br>المالك {{ $inspection->property->owner->name }} · <span dir="ltr">{{ $inspection->property->owner->phone }}</span>
                @endif
            </p>
            @if ($inspection->notes)<p><b>الطالب طلب التركيز على:</b> {{ $inspection->notes }}</p>@endif
            @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

            <form method="POST" enctype="multipart/form-data" action="{{ route('dashboard.inspections.update', $inspection) }}">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="status">حالة الطلب</label>
                        <select id="status" name="status" class="form-control">
                            @foreach (\App\Models\InspectionRequest::STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected(old('status', $inspection->status) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="result">نتيجة المعاينة</label>
                        <select id="result" name="result" class="form-control">
                            <option value="">لسه ما اتعاينتش</option>
                            @foreach (\App\Models\InspectionRequest::RESULTS as $key => $label)
                                <option value="{{ $key }}" @selected(old('result', $inspection->result) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="images">صور المعاينة</label>
                        <input type="file" id="images" name="images[]" class="form-control" multiple accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">لحد 12 صورة في المرة، وبتتخزن خاصة لصاحب الطلب.</small>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="report_notes">ملاحظات التقرير</label>
                        <textarea id="report_notes" name="report_notes" class="form-control" rows="7" maxlength="5000"
                                  placeholder="الحالة الحقيقية، الميه والنت، الفرش، الشارع، وأي فرق عن المعروض.">{{ old('report_notes', $inspection->report_notes) }}</textarea>
                    </div>
                </div>
                @if ($inspection->report_images)
                    <div class="row mb-3">
                        @foreach ($inspection->report_images as $i => $path)
                            <div class="col-md-3 mb-2">
                                <img src="{{ route('inspections.image', [$inspection, $i]) }}" alt="صورة معاينة {{ $i + 1 }}"
                                     style="width:100%;height:160px;object-fit:cover;border-radius:6px">
                            </div>
                        @endforeach
                    </div>
                @endif
                <button class="btn btn-primary">حفظ</button>
                <a href="{{ route('dashboard.inspections.index') }}" class="btn btn-secondary">رجوع</a>
            </form>
        </div></div>
    </div></section>
@endsection
