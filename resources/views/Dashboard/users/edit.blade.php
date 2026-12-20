@extends('Dashboard.master')

@section('title', 'تعديل مستخدم')
@section('headName', 'تعديل مستخدم')
@section('pageName', 'لوحة التحكم')

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- نعدّل عرض الـ Form لـ 80% -->
                <div class="col-md-10 mx-auto">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title">تعديل بيانات المستخدم</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <!-- Form لتعديل المستخدم -->
                            <form action="{{ route('users.update', $user->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <!-- الاسم -->
                                <div class="form-group">
                                    <label for="name">الاسم</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="أدخل الاسم" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- الإيميل -->
                                <div class="form-group">
                                    <label for="email">البريد الإلكتروني</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="أدخل الإيميل" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- كلمة المرور -->
                                <div class="form-group">
                                    <label for="password">كلمة المرور (اتركها فارغة إذا لم ترغب في التغيير)</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="اتركها فارغة للإبقاء على الحالية" minlength="8" autocomplete="new-password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- الرول ورقم الهاتف جنب بعض -->
                                <div class="row">
                                    <!-- الرول -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="role">الصلاحية</label>
                                            <select class="form-control @error('role') is-invalid @enderror" id="role" name="role" required>
                                                <option value="" disabled>اختر الصلاحية</option>
                                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>مدير</option>
                                                <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>مستخدم</option>
                                                <option value="owner" {{ old('role', $user->role) == 'owner' ? 'selected' : '' }}>مالك</option>
                                            </select>
                                            @error('role')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- رقم الهاتف -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone">رقم الهاتف</label>
                                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="أدخل رقم الهاتف" required pattern="[0-9]{10,15}">
                                            @error('phone')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- الأزرار -->
                                <div class="sk-actions">
                                    <button type="submit" class="btn btn-success">حفظ التعديلات</button>
                                    <a href="{{ route('users.index') }}" class="btn btn-secondary">إلغاء</a>
                                </div>
                            </form>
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

