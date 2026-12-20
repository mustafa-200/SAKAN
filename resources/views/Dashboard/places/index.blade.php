@extends('Dashboard.master')

@section('title', 'الأماكن')
@section('places-active', 'active')
@section('headName', 'قائمة الأماكن ')
@section('pageName', 'لوحة التحكم')

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">إدارة الأماكن</h3>
                            <div class="card-tools">
                                <a href="{{ route('places.create') }}" class="btn btn-primary btn-sm">إضافة مكان جديد</a>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="placesTable" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">المعرّف</th>
                                        <th scope="col">الاسم</th>
                                        <th scope="col">الوصف</th>
                                        <th scope="col">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($places as $place)
                                        <tr>
                                            <td>{{ $place->id }}</td>
                                            <td>{{ $place->name }}</td>
                                            <td>{{ $place->description ?? 'لا يوجد وصف' }}</td>
                                            <td>
                                                <a href="{{ route('places.edit', $place->id) }}" class="btn btn-info btn-sm">تعديل</a>
                                                <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal{{ $place->id }}">
                                                    حذف
                                                </button>
                                                <!-- الـ Modal -->
                                                <div class="modal fade" id="deleteModal{{ $place->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $place->id }}" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-danger text-white">
                                                                <h5 class="modal-title" id="deleteModalLabel{{ $place->id }}">تأكيد الحذف</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="إغلاق">
                                                                    <span aria-hidden="true">×</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                هل أنت متأكد من حذف المكان <strong>{{ $place->name }}</strong>؟
                                                                <br>
                                                                <small class="text-muted">هذا الإجراء لا يمكن التراجع عنه</small>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                                                                <form action="{{ route('places.destroy', $place->id) }}" method="POST" style="display:inline;">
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
                                            <td colspan="4" class="text-center">لا توجد أماكن متاحة.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {{-- روابط الصفحات: البحث أعلاه يفلتر صفوف هذه الصفحة فقط --}}
                            {{ $places->links('pagination::bootstrap-4') }}
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection

