@extends('Dashboard.master')
@section('title', 'طلبات التواصل')
@section('headName', 'طلبات التواصل')
@section('pageName', 'لوحة التحكم')

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">طلبات التواصل</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="contactRequestsTable" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">الاسم</th>
                                        <th scope="col">البريد الإلكتروني</th>
                                        <th scope="col">رقم الهاتف</th>
                                        <th scope="col">الرسالة</th>
                                        <th scope="col">تاريخ الإرسال</th>
                                        <th scope="col">الحالة والإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($messages as $index => $message)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $message->name }}</td>
                                            <td><a class="sk-ltr" href="mailto:{{ $message->email }}">{{ $message->email }}</a></td>
                                            <td>
                                                @if ($message->phone)
                                                    <a class="sk-ltr" href="tel:{{ $message->phone }}">{{ $message->phone }}</a>
                                                @else
                                                    غير متوفر
                                                @endif
                                            </td>
                                            <td class="sk-msg">{{ $message->message }}</td>
                                            <td>{{ $message->created_at->format('Y-m-d') }}</td>
                                            <td>
                                                <!-- زر تحديث الحالة -->
                                                <form action="{{ route('contact.update', $message->id) }}" method="POST"
                                                    style="display: inline;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <span class="sk-badge sk-badge--{{ $message->status === 'replied' ? 'replied' : 'pending' }}">{{ $message->status === 'replied' ? 'تم الرد' : 'بانتظار الرد' }}</span>
                                                    <label class="sr-only" for="status-{{ $message->id }}">تغيير حالة رسالة {{ $message->name }}</label>
                                                    <select id="status-{{ $message->id }}" name="status" class="form-control form-control-sm mt-2" onchange="this.form.submit()">
                                                        <option value="pending"
                                                            {{ $message->status == 'pending' ? 'selected' : '' }}>بانتظار الرد
                                                        </option>
                                                        <option value="replied"
                                                            {{ $message->status == 'replied' ? 'selected' : '' }}>تم الرد
                                                        </option>
                                                    </select>
                                                </form>
                                                <!-- زر الحذف -->
                                                <form action="{{ route('contact.delete', $message->id) }}" method="POST"
                                                    style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('حذف رسالة {{ $message->name }} نهائيًا؟ لا يمكن التراجع.')">حذف</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="sk-empty">
                                            <td colspan="7">لا توجد طلبات تواصل حتى الآن. أول رسالة من صفحة «تواصل معنا» ستظهر هنا.</td>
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

