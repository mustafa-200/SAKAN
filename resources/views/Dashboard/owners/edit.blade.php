@extends('Dashboard.master')

@section('title', 'تعديل مالك')
@section('headName', 'تعديل مالك')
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
                            <h3 class="card-title">تعديل بيانات المالك</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <!-- Form لتعديل المالك -->
                            <form action="{{ route('owners.update', $owner->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <!-- الاسم -->
                                <div class="form-group">
                                    <label for="name">الاسم <span class="sk-req" aria-hidden="true">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="name" name="name" value="{{ old('name', $owner->name) }}"
                                        placeholder="أدخل الاسم" required maxlength="255" autocomplete="name">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- العنوان -->
                                <div class="form-group">
                                    <label for="address">العنوان <span class="sk-req" aria-hidden="true">*</span></label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror"
                                        id="address" name="address" value="{{ old('address', $owner->address) }}"
                                        placeholder="أدخل العنوان" required maxlength="255">
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- رقم الهاتف -->
                                <div class="form-group">
                                    <label for="phone">رقم الهاتف</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                        id="phone" name="phone" value="{{ old('phone', $owner->phone) }}"
                                        placeholder="أدخل رقم الهاتف" pattern="[0-9]{10,15}" inputmode="tel" autocomplete="tel" title="من 10 إلى 15 رقمًا">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                @include('Dashboard.owners.partials.user-account', [
                                    'owner' => $owner,
                                    'ownerUsers' => $ownerUsers ?? collect(),
                                ])

                                <!-- الأزرار -->
                                <div class="sk-actions">
                                    <button type="submit" class="btn btn-success">تعديل</button>
                                    <a href="{{ route('owners.index') }}" class="btn btn-secondary">إلغاء</a>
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

