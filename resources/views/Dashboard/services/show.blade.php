@extends('Dashboard.master')
@section('title','بيانات خدمة') @section('headName','بيانات خدمة') @section('pageName','لوحة التحكم')
@section('content')
<section class="content"><div class="container-fluid"><div class="card sk-form-card">
<div class="card-header"><h3 class="card-title">{{ $service->name }}</h3></div>
<div class="card-body"><p>{{ $service->description }}</p>
<dl class="row"><dt class="col-sm-4">الموقع</dt><dd class="col-sm-8">{{ $service->location }}</dd>
<dt class="col-sm-4">التقييم</dt><dd class="col-sm-8">{{ $service->rating }}</dd>
<dt class="col-sm-4">الأماكن</dt><dd class="col-sm-8">{{ $service->places->pluck('name')->join('، ') ?: 'غير مرتبطة بمكان' }}</dd></dl>
<a href="{{ route('services.edit',$service->id) }}" class="btn btn-primary">تعديل</a>
<a href="{{ route('services.index') }}" class="btn btn-secondary">رجوع للقائمة</a>
</div></div></div></section>
@endsection
