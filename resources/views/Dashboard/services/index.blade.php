@extends('Dashboard.master')

@section('title', 'إدارة الخدمات')
@section('services-active', 'active')
@section('headName', 'الخدمات')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">إدارة الخدمات</h3>
                            <div class="card-tools">
                                <a href="{{ route('services.create') }}" class="btn btn-primary btn-sm">إضافة خدمة جديدة</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="servicesTable" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">المعرّف</th>
                                        <th scope="col">الاسم</th>
                                        <th scope="col">الوصف</th>
                                        <th scope="col">التقييم</th>
                                        <th scope="col">الموقع</th>
                                        <th scope="col">الصورة</th>
                                        <th scope="col">الأماكن المرتبطة</th>
                                        <th scope="col">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($services as $service)
                                        <tr>
                                            <td>{{ $service->id }}</td>
                                            <td>{{ $service->name }}</td>
                                            <td>{{ $service->description }}</td>
                                            <td><span class="sk-badge sk-badge--editor">{{ $service->rating }} / 5</span></td>
                                            <td>{{ $service->location }}</td>
                                            <td>
                                                @if ($service->image_path)
                                                    <img src="{{ asset('storage/' . $service->image_path) }}"
                                                        alt="{{ $service->name }}" loading="lazy">
                                                @else
                                                    <span>لا توجد صورة</span>
                                                @endif
                                            </td>
                                            <td>
                                                @forelse ($service->places as $place)
                                                    <span class="sk-badge sk-badge--user mb-1">{{ $place->name }}</span>
                                                @empty
                                                    لا توجد أماكن
                                                @endforelse
                                            </td>
                                            <td>
                                                <a href="{{ route('services.edit', $service->id) }}"
                                                    class="btn btn-info btn-sm">تعديل</a>
                                                <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                    data-target="#deleteModal{{ $service->id }}">
                                                    حذف
                                                </button>
                                                <div class="modal fade" id="deleteModal{{ $service->id }}" tabindex="-1"
                                                    role="dialog" aria-labelledby="deleteModalLabel{{ $service->id }}"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-danger text-white">
                                                                <h5 class="modal-title" id="deleteModalLabel{{ $service->id }}">
                                                                    تأكيد الحذف</h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="إغلاق">
                                                                    <span aria-hidden="true">×</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                هل أنت متأكد من حذف الخدمة
                                                                <strong>{{ $service->name }}</strong>؟
                                                                <br>
                                                                <small class="text-muted">هذا الإجراء لا يمكن التراجع
                                                                    عنه</small>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">إلغاء</button>
                                                                <form action="{{ route('services.destroy', $service->id) }}"
                                                                    method="POST" style="display:inline;">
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
                                            <td colspan="8" class="text-center">لا توجد خدمات متاحة.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {{-- روابط الصفحات: البحث أعلاه يفلتر صفوف هذه الصفحة فقط --}}
                            {{ $services->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

