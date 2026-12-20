@extends('Dashboard.master')

@section('title', 'تعديل الخدمة')
@section('services-active', 'active')
@section('headName', 'تعديل الخدمة')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">تعديل الخدمة</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('services.update', $service) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="name" class="form-label">اسم الخدمة</label>
                                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $service->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">الوصف</label>
                                    <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $service->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="rating" class="form-label">التقييم <span class="sk-hint" style="display:inline">(من 0 إلى 5)</span></label>
                                    <input type="number" step="0.1" id="rating" name="rating" class="form-control @error('rating') is-invalid @enderror" value="{{ old('rating', $service->rating) }}" min="0" max="5" required>
                                    @error('rating')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="location" class="form-label">الموقع</label>
                                    <input type="text" id="location" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location', $service->location) }}" required>
                                    @error('location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="image_path" class="form-label">الصورة <span class="sk-hint" style="display:inline">(اتركها فارغة للإبقاء على الحالية)</span></label>
                                    <input type="file" accept="image/jpeg,image/png,image/gif" id="image_path" name="image_path" class="form-control @error('image_path') is-invalid @enderror">
                                    @if ($service->image_path)
                                        <img src="{{ asset('storage/' . $service->image_path) }}" class="mt-2" style="width:140px;height:100px;object-fit:cover;border-radius:10px" alt="{{ $service->name }}">
                                    @endif
                                    <small class="sk-hint">JPG أو PNG أو GIF، بحد أقصى 2 ميجابايت. ستظهر معاينة قبل الحفظ.</small>
                                    @error('image_path')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="place_ids" class="form-label">الأماكن المرتبطة</label>
                                    <select name="place_ids[]" id="place_ids" class="form-control @error('place_ids') is-invalid @enderror" multiple>
                                        @foreach ($places as $place)
                                            <option value="{{ $place->id }}" {{ in_array($place->id, old('place_ids', $service->places->pluck('id')->toArray())) ? 'selected' : '' }}>
                                                {{ $place->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('place_ids')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">تحديث</button>
                                <a href="{{ route('services.index') }}" class="btn btn-secondary">رجوع</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
