@extends('Dashboard.master')
@section('title', 'بيانات مستخدم')
@section('headName', 'بيانات مستخدم')
@section('pageName', 'لوحة التحكم')

@section('content')
    {{-- الكنترولر يمرّر المستخدم الواحد باسم $users، فأبقيناه كما هو --}}
    <section class="content">
        <div class="container-fluid">
            <div class="card sk-form-card">
                <div class="card-header">
                    <h3 class="card-title">{{ $users->name }}</h3>
                    <span class="sk-badge sk-badge--{{ in_array($users->role, ['admin', 'owner', 'user']) ? $users->role : 'user' }}">{{ ['admin' => 'مدير', 'owner' => 'مالك', 'user' => 'مستخدم'][$users->role] ?? $users->role }}</span>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">المعرّف</dt>
                        <dd class="col-sm-8">{{ $users->id }}</dd>

                        <dt class="col-sm-4">البريد الإلكتروني</dt>
                        <dd class="col-sm-8"><a class="sk-ltr" href="mailto:{{ $users->email }}">{{ $users->email }}</a></dd>

                        <dt class="col-sm-4">رقم الهاتف</dt>
                        <dd class="col-sm-8">
                            @if ($users->phone)
                                <a class="sk-ltr" href="tel:{{ $users->phone }}">{{ $users->phone }}</a>
                            @else
                                غير متوفر
                            @endif
                        </dd>

                        <dt class="col-sm-4">تاريخ الانضمام</dt>
                        <dd class="col-sm-8">{{ $users->created_at?->format('Y-m-d') }}</dd>
                    </dl>

                    <div class="sk-actions mt-4">
                        <a href="{{ route('users.edit', $users->id) }}" class="btn btn-primary">تعديل البيانات</a>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">رجوع للقائمة</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
