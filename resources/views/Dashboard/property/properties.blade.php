@extends('Dashboard.master')
@section('title', 'الشقق والعقارات')
@section('headName', 'الشقق والعقارات')
@section('pageName', 'لوحة التحكم')

@php
    $unitTypes = ['apartment' => 'شقة كاملة', 'room' => 'غرفة', 'bed' => 'سرير', 'studio' => 'استوديو'];
    $genders = ['male' => 'طلاب فقط', 'female' => 'طالبات فقط', 'all' => 'طلاب وطالبات'];
@endphp

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">إدارة العقارات</h3>
                    <div class="card-tools">
                        <a href="{{ route('dashboard.properties.create') }}" class="btn btn-primary btn-sm">إضافة شقة جديدة</a>
                    </div>
                </div>

                <div class="card-body">
                    <table id="propertiesTable" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th scope="col">الشقة</th>
                                <th scope="col">النوع ولمن</th>
                                <th scope="col">السعر</th>
                                <th scope="col">الغرف والحمّامات</th>
                                <th scope="col">المالك</th>
                                <th scope="col">الإتاحة</th>
                                <th scope="col">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($properties as $property)
                                <tr>
                                    <td>
                                        <div class="sk-property-cell">
                                            @if ($property->images->isNotEmpty())
                                                <img src="{{ asset($property->images->first()->image_path) }}"
                                                    loading="lazy" alt="">
                                            @else
                                                <span class="sk-property-cell__none" aria-hidden="true">
                                                    <i class="fas fa-home"></i>
                                                </span>
                                            @endif
                                            <span>
                                                <strong>{{ $property->title }}</strong>
                                                <small>{{ $property->location }}</small>
                                                <small>
                                                    رقم {{ $property->id }}
                                                    @if ($property->images->count() > 1)
                                                        · {{ $property->images->count() }} صور
                                                    @elseif ($property->images->isEmpty())
                                                        · بلا صور
                                                    @endif
                                                    @if ($property->latitude && $property->longitude)
                                                        · على الخريطة
                                                    @endif
                                                </small>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        {{ $unitTypes[$property->unit_type] ?? 'شقة كاملة' }}
                                        <small class="sk-cell-sub">
                                            {{ $genders[$property->gender] ?? 'طلاب وطالبات' }}
                                            @if ($property->is_furnished) · مفروشة @endif
                                        </small>
                                    </td>
                                    <td>
                                        {{ number_format($property->price) }} جنيه
                                        @if ($property->deposit)
                                            <small class="sk-cell-sub">تأمين {{ number_format($property->deposit) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $property->rooms }} غرفة · {{ $property->bathroom }} حمّام
                                        @if ($property->tenants)
                                            <small class="sk-cell-sub">{{ $property->tenants }} مستأجر</small>
                                        @endif
                                    </td>
                                    <td>{{ $property->owner->name ?? 'غير محدد' }}</td>
                                    <td>
                                        @if ($property->is_available)
                                            <span class="sk-badge sk-badge--available">متاحة</span>
                                        @else
                                            <span class="sk-badge sk-badge--unavailable">غير متاحة</span>
                                        @endif
                                        @if ($property->isHidden())
                                            <br><span class="sk-badge sk-badge--rejected">مخفية من الموقع</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="sk-row-actions">
                                            <a href="{{ route('dashboard.properties.edit', $property->id) }}"
                                                class="btn btn-info btn-sm">تعديل</a>
                                            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                data-target="#deleteModal{{ $property->id }}">حذف</button>
                                        </div>

                                        <div class="modal fade" id="deleteModal{{ $property->id }}" tabindex="-1"
                                            role="dialog" aria-labelledby="deleteModalLabel{{ $property->id }}"
                                            aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteModalLabel{{ $property->id }}">تأكيد الحذف</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="إغلاق">
                                                            <span aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        هل أنت متأكد من حذف العقار
                                                        <strong>{{ $property->title }}</strong>؟
                                                        <br>
                                                        <small class="text-muted">هذا الإجراء لا يمكن التراجع عنه</small>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                                                        <form action="{{ route('dashboard.properties.destroy', $property->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">حذف</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="sk-empty">
                                    <td colspan="7">
                                        لا توجد شقق بعد.
                                        <a href="{{ route('dashboard.properties.create') }}">أضف أول شقة</a>
                                        وستظهر هنا وفي الموقع.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if (method_exists($properties, 'links'))
                        {{ $properties->links() }}
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
