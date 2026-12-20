@extends('Dashboard.master')

@section('title', 'إضافة خدمة')
@section('services-active', 'active')
@section('headName', 'إضافة خدمة')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">إضافة خدمة جديدة</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="name" class="form-label">اسم الخدمة</label>
                                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">الوصف</label>
                                    <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="rating" class="form-label">التقييم <span class="sk-hint" style="display:inline">(من 0 إلى 5)</span></label>
                                    <input type="number" step="0.1" id="rating" name="rating" class="form-control @error('rating') is-invalid @enderror" value="{{ old('rating', 0.0) }}" min="0" max="5" required>
                                    @error('rating')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="location" class="form-label">الموقع</label>
                                    <input type="text" id="location" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" required>
                                    @error('location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="image_path" class="form-label">الصورة</label>
                                    <input type="file" accept="image/jpeg,image/png,image/gif" id="image_path" name="image_path" class="form-control @error('image_path') is-invalid @enderror">
                                    <small class="sk-hint">JPG أو PNG أو GIF، بحد أقصى 2 ميجابايت. ستظهر معاينة قبل الحفظ.</small>
                                    @error('image_path')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="place_ids" class="form-label">الأماكن المرتبطة</label>
                                    <select name="place_ids[]" id="place_ids" class="form-control @error('place_ids') is-invalid @enderror" multiple>
                                        <option value="" disabled>اختر الأماكن</option>
                                        @forelse ($places as $place)
                                            <option value="{{ $place->id }}" {{ in_array($place->id, old('place_ids', [])) ? 'selected' : '' }}>
                                                {{ $place->name }}
                                            </option>
                                        @empty
                                            <option value="" disabled>لا توجد أماكن متاحة</option>
                                        @endforelse
                                    </select>
                                    @error('place_ids')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">يمكنك اختيار أكثر من مكان بالضغط على Ctrl (أو Cmd على Mac).</small>
                                </div>
                                <button type="submit" class="btn btn-primary">إضافة</button>
                                <a href="{{ route('services.index') }}" class="btn btn-secondary">رجوع</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

