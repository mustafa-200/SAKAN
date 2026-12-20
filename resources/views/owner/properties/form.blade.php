@extends('owner.layout')

@php $editing = !empty($property); @endphp

@section('title', $editing ? 'تعديل شقة' : 'إضافة شقة')

@section('styles')
    @include('Dashboard.property.partials.map-styles')
@endsection

@section('content')
    <div class="sk-owner-head">
        <div>
            <h1>{{ $editing ? 'تعديل الشقة' : 'إضافة شقة جديدة' }}</h1>
            <p>
                {{ $editing
                    ? 'غيّر اللي انت عاوزه ودوس حفظ. لو الشقة اتحجزت، شيل علامة «متاحة للحجز الآن».'
                    : 'املى البيانات دي مرة واحدة، وشقتك هتظهر للطلاب في الموقع. اللي جنبه نجمة لازم يتملى.' }}
            </p>
        </div>
    </div>

    <div class="card sk-form-card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>في حاجة ناقصة أو محتاجة تصليح:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" enctype="multipart/form-data"
                action="{{ $editing ? route('owner.properties.update', $property->id) : route('owner.properties.store') }}">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                {{-- نفس حقول لوحة التحكم بالظبط، من غير اختيار مالك:
                     الشقة بتتسجل على حساب صاحبها اللي داخل. --}}
                @include('Dashboard.property.partials.fields', [
                    'property' => $property,
                    'owners' => null,
                    'imagesRequired' => ! $editing,
                ])

                @if ($editing && $property->images->isNotEmpty())
                    <fieldset class="sk-fieldset">
                        <legend>صور الشقة دلوقتي ({{ $property->images->count() }})</legend>
                        <p class="sk-hint">علّم على أي صورة عاوز تشيلها، وهتتحذف لما تدوس حفظ.</p>
                        <div class="sk-current-images">
                            @foreach ($property->images as $image)
                                <figure>
                                    <img src="{{ asset($image->image_path) }}" alt="صورة من {{ $property->title }}" loading="lazy">
                                    <label class="sk-delete-image" for="deleted-image-{{ $image->id }}">
                                        <input type="checkbox" id="deleted-image-{{ $image->id }}"
                                            name="deleted_images[]" value="{{ $image->id }}"
                                            {{ in_array($image->id, old('deleted_images', [])) ? 'checked' : '' }}>
                                        احذف الصورة دي
                                    </label>
                                </figure>
                            @endforeach
                        </div>
                    </fieldset>
                @endif

                <div class="sk-actions">
                    <button type="submit" class="btn btn-primary">
                        {{ $editing ? 'حفظ التعديلات' : 'نشر الشقة' }}
                    </button>
                    <a href="{{ route('owner.properties.index') }}" class="btn btn-secondary">رجوع لشققي</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    @include('Dashboard.property.partials.map-script')
@endsection
