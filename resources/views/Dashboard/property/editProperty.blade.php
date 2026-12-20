@extends('Dashboard.master')

@section('title', 'تعديل شقة')
@section('headName', 'تعديل شقة')
@section('pageName', 'لوحة التحكم')

@section('styles')
    @include('Dashboard.property.partials.map-styles')
@endsection

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="card sk-form-card">
                <div class="card-header"><h3 class="card-title">تعديل: {{ $property->title }}</h3></div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <strong>راجع الحقول التالية:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('dashboard.properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @include('Dashboard.property.partials.fields', [
                            'property' => $property,
                            'owners' => $owners,
                            'imagesRequired' => false,
                        ])

                        <div class="sk-actions">
                            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                            <a href="{{ route('properties') }}" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </form>

                    {{-- خارج نموذج التعديل عمدًا: حذف كل صورة نموذج مستقل،
                         والنموذج داخل نموذج لا يعمل في المتصفح. --}}
                    <fieldset class="sk-fieldset mt-4">
                        <legend>الصور الحالية ({{ $property->images->count() }})</legend>
                        @if ($property->images->isNotEmpty())
                            <div class="sk-current-images">
                                @foreach ($property->images as $image)
                                    <figure>
                                        <img src="{{ asset($image->image_path) }}" alt="صورة من {{ $property->title }}" loading="lazy">
                                        <form action="{{ route('dashboard.property.image.delete', $image->id) }}" method="POST"
                                            data-confirm="حذف هذه الصورة نهائيًا؟ لا يمكن التراجع.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">حذف الصورة</button>
                                        </form>
                                    </figure>
                                @endforeach
                            </div>
                        @else
                            <p class="sk-hint">لا توجد صور لهذه الشقة بعد. ارفع صورًا من الحقل أعلاه ثم احفظ.</p>
                        @endif
                    </fieldset>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    @include('Dashboard.property.partials.map-script')
@endsection
