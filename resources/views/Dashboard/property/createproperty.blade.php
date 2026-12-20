@extends('Dashboard.master')

@section('title', 'إضافة شقة')
@section('headName', 'إضافة شقة')
@section('pageName', 'لوحة التحكم')

@section('styles')
    @include('Dashboard.property.partials.map-styles')
@endsection

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="card sk-form-card">
                <div class="card-header"><h3 class="card-title">شقة جديدة</h3></div>
                <div class="card-body">
                    <form action="{{ route('dashboard.properties.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        @include('Dashboard.property.partials.fields', [
                            'property' => null,
                            'owners' => $owners,
                            'imagesRequired' => true,
                        ])

                        <div class="sk-actions">
                            <button type="submit" class="btn btn-primary">نشر الشقة</button>
                            <a href="{{ route('properties') }}" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    @include('Dashboard.property.partials.map-script')
@endsection
