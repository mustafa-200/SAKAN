@extends('Dashboard.master')
@section('title', 'المالكون')
@section('headName', 'المالكون')
@section('pageName', 'لوحة التحكم')

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">قائمة أصحاب العقارات</h3>
                            <div class="card-tools">
                                <a href="{{ route('owners.create') }}" class="btn btn-primary btn-sm">إضافة مالك</a>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="ownersTable" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">المعرف</th>
                                        <th scope="col">الاسم</th>
                                        <th scope="col">العنوان</th>
                                        <th scope="col">رقم الهاتف</th>
                                        <th scope="col">عدد الشقق</th>
                                        <th scope="col">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($owners as $owner)
                                        <tr>
                                            <td>{{ $owner->id }}</td>
                                            <td>{{ $owner->name }}</td>
                                            <td>{{ $owner->address }}</td>
                                            <td>@if ($owner->phone)<a class="sk-ltr" href="tel:{{ $owner->phone }}">{{ $owner->phone }}</a>@else غير متوفر @endif</td>
                                            <td>{{ $owner->properties_count }}</td>

                                            <td>
                                                <a href="{{ route('owners.edit', $owner->id) }}"
                                                    class="btn btn-info btn-sm">تعديل</a>
                                                <!-- زر لفتح الـ Modal -->
                                                <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                    data-target="#deleteModal{{ $owner->id }}">
                                                    حذف
                                                </button>

                                                <!-- الـ Modal -->
                                                <div class="modal fade" id="deleteModal{{ $owner->id }}" tabindex="-1"
                                                    role="dialog" aria-labelledby="deleteModalLabel{{ $owner->id }}"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-danger text-white">
                                                                <h5 class="modal-title"
                                                                    id="deleteModalLabel{{ $owner->id }}">تأكيد الحذف
                                                                </h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="إغلاق">
                                                                    <span aria-hidden="true">×</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                هل أنت متأكد من حذف المالك
                                                                <strong>{{ $owner->name }}</strong>؟
                                                                <br>
                                                                <small class="text-muted">
                                                                    هذا الإجراء لا يمكن التراجع عنه
                                                                </small>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">إلغاء</button>
                                                                <form action="{{ route('owners.destroy', $owner->id) }}"
                                                                    method="POST" style="display:inline;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="btn btn-danger">حذف</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="sk-empty">
                                            <td colspan="6">لا يوجد مالكون بعد. أضف مالكًا أولًا حتى تتمكن من ربط الشقق به.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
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

