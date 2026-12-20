@extends('Dashboard.master')
@section('title', 'المستخدمين')
@section('headName', 'المستخدمين')
@section('pageName', 'لوحة التحكم')

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">إدارة المستخدمين</h3>
                            <div class="card-tools">
                                <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm">إضافة مستخدم</a>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="usersTable" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">المعرّف</th>
                                        <th scope="col">الاسم</th>
                                        <th scope="col">البريد الإلكتروني</th>
                                        <th scope="col">الصلاحية</th>
                                        <th scope="col">تاريخ الانضمام</th>
                                        <th scope="col">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($users as $user)
                                        <tr>
                                            <td>{{ $user->id }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td><span class="sk-ltr">{{ $user->email }}</span></td>
                                            <td><span class="sk-badge sk-badge--{{ in_array($user->role, ['admin', 'editor', 'user']) ? $user->role : 'user' }}">{{ ['admin' => 'مدير', 'editor' => 'محرر', 'user' => 'مستخدم'][$user->role] ?? $user->role }}</span></td>
                                            <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                            <td>
                                                <a href="{{ route('users.show', $user->id) }}"
                                                    class="btn btn-secondary btn-sm">عرض</a>
                                                <a href="{{ route('users.edit', $user->id) }}"
                                                    class="btn btn-info btn-sm">تعديل</a>
                                                <!-- زر لفتح الـ Modal -->
                                                <button type="button" class="btn btn-danger btn-sm" data-toggle="modal"
                                                    data-target="#deleteModal{{ $user->id }}">
                                                    حذف
                                                </button>

                                                <!-- الـ Modal -->
                                                <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1"
                                                    role="dialog" aria-labelledby="deleteModalLabel{{ $user->id }}"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-danger text-white">
                                                                <h5 class="modal-title"
                                                                    id="deleteModalLabel{{ $user->id }}">تأكيد الحذف
                                                                </h5>
                                                                <button type="button" class="close" data-dismiss="modal"
                                                                    aria-label="إغلاق">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                هل أنت متأكد من حذف المستخدم
                                                                <strong>{{ $user->name }}</strong>؟
                                                                <br>
                                                                <small class="text-muted">
                                                                    هذا الإجراء لا يمكن التراجع عنه
                                                                </small>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-dismiss="modal">إلغاء</button>
                                                                <form action="{{ route('users.destroy', $user->id) }}"
                                                                    method="POST" style="display:inline;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="btn btn-danger">حذف نهائي</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="sk-empty"><td colspan="6">لا يوجد مستخدمون بعد.</td></tr>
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

