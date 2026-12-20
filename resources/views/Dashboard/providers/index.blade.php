@extends('Dashboard.master')
@section('title', 'مقدمو الخدمة والعمولات')
@section('headName', 'مقدمو الخدمة والعمولات')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content"><div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">خدمات بعد السكن</h3>
                <div class="card-tools">
                    <a href="{{ route('dashboard.service-requests.index') }}" class="btn btn-secondary btn-sm">طلبات الطلبة</a>
                    <a href="{{ route('dashboard.providers.create') }}" class="btn btn-primary btn-sm">مقدم خدمة جديد</a>
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted">العمولة على مقدم الخدمة حسب الاتفاق، والطالب ما بيدفعش لسكني. العمولة بتثبت لما الطلب يتم، ودي محاسبة وتتبع عملاء مش دفع إلكتروني.</p>
                <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead><tr>
                        <th>المقدم</th><th>الخدمة</th><th>الاتفاق</th><th>عملاء من سكني</th>
                        <th>طلبات تمت</th><th>عمولة مستحقة</th><th>اتحصلت</th><th>الحالة</th><th>الإجراءات</th>
                    </tr></thead>
                    <tbody>
                    @forelse ($providers as $provider)
                        <tr>
                            <td><b>{{ $provider->name }}</b><br><span dir="ltr">{{ $provider->phone }}</span>
                                @if ($provider->area)<br>{{ $provider->area }}@endif</td>
                            <td>{{ $provider->categoryLabel() }}
                                @if ($provider->service)<br><small class="text-muted">مربوط بخدمة المدينة: {{ $provider->service->name }}</small>@endif</td>
                            <td>{{ $provider->commissionLabel() }}</td>
                            <td><b>{{ $provider->requests_count }}</b></td>
                            <td>{{ $provider->completed_count }}</td>
                            <td><b>{{ number_format($provider->commission_due, 2) }} جنيه</b></td>
                            <td>{{ number_format($provider->commission_collected_sum, 2) }} جنيه</td>
                            <td><span class="badge badge-{{ $provider->is_active ? 'success' : 'secondary' }}">{{ $provider->is_active ? 'شغال' : 'موقوف' }}</span></td>
                            <td>
                                <a href="{{ route('dashboard.providers.edit', $provider) }}" class="btn btn-info btn-sm">تعديل</a>
                                <form action="{{ route('dashboard.providers.destroy', $provider) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('تمسح المقدم؟ لو له طلبات هيتوقف بس عشان الحسابات.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center">مفيش مقدمي خدمة بعد.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div></section>
@endsection
