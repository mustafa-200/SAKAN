@extends('Dashboard.master')
@section('title','بيانات مكان') @section('headName','بيانات مكان') @section('pageName','لوحة التحكم')
@section('content')
<section class="content"><div class="container-fluid"><div class="card sk-form-card">
<div class="card-header"><h3 class="card-title">{{ $place->name }}</h3></div>
<div class="card-body"><p>{{ $place->description ?: 'لا يوجد وصف.' }}</p>
<h4>الخدمات المرتبطة</h4><ul>@forelse($place->services as $service)<li>{{ $service->name }}</li>@empty<li>لا توجد خدمات مرتبطة.</li>@endforelse</ul>
<a href="{{ route('places.edit',$place->id) }}" class="btn btn-primary">تعديل</a>
<a href="{{ route('places.index') }}" class="btn btn-secondary">رجوع للقائمة</a>
</div></div></div></section>
@endsection
