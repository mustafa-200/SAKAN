@extends('Dashboard.master')
@section('title','بيانات مالك') @section('headName','بيانات مالك') @section('pageName','لوحة التحكم')
@section('content')
<section class="content"><div class="container-fluid"><div class="card sk-form-card">
<div class="card-header"><h3 class="card-title">{{ $owner->name }}</h3></div>
<div class="card-body"><dl class="row">
<dt class="col-sm-4">العنوان</dt><dd class="col-sm-8">{{ $owner->address }}</dd>
<dt class="col-sm-4">رقم الهاتف</dt><dd class="col-sm-8">{{ $owner->phone ?: 'غير متوفر' }}</dd>
<dt class="col-sm-4">عدد الشقق</dt><dd class="col-sm-8">{{ $owner->properties_count }}</dd></dl>
<ul>@forelse($owner->properties as $property)<li><a href="{{ route('theme.Property-details',$property->id) }}">{{ $property->title }}</a></li>@empty<li>لا توجد شقق مرتبطة بهذا المالك.</li>@endforelse</ul>
<a href="{{ route('owners.edit',$owner->id) }}" class="btn btn-primary">تعديل</a>
<a href="{{ route('owners.index') }}" class="btn btn-secondary">رجوع للقائمة</a>
</div></div></div></section>
@endsection
