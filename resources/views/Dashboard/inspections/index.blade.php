@extends('Dashboard.master')
@section('title', 'المعاينات الموثقة')
@section('headName', 'المعاينات الموثقة')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content"><div class="container-fluid">
        <div class="card">
            <div class="card-header"><h3 class="card-title">طلبات المعاينة الاختيارية</h3></div>
            <div class="card-body">
                <p class="text-muted">السعر الحالي {{ number_format((float) config('site.inspection_fee')) }} جنيه من إعداد واحد، وكل طلب مثبّت بسعر يوم ما اتبعت. الدفع بره الموقع، والتقرير لصاحب الطلب بس.</p>
                <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead><tr><th>الطالب</th><th>الشقة</th><th>السعر</th><th>الحالة</th><th>النتيجة</th><th>الإجراءات</th></tr></thead>
                    <tbody>
                    @forelse ($inspections as $inspection)
                        <tr>
                            <td><b>{{ $inspection->user->name }}</b><br><span dir="ltr">{{ $inspection->phone }}</span>
                                <br><small class="text-muted" dir="ltr">{{ $inspection->created_at->format('Y/m/d') }}</small></td>
                            <td><b>{{ $inspection->property->title }}</b><br>{{ $inspection->property->location }}
                                @if ($inspection->notes)<br><small>يركز على: {{ $inspection->notes }}</small>@endif</td>
                            <td>{{ number_format((float) $inspection->fee) }} جنيه</td>
                            <td><span class="badge badge-{{ $inspection->status === 'done' ? 'success' : 'secondary' }}">{{ $inspection->statusLabel() }}</span></td>
                            <td>{{ $inspection->resultLabel() ?? 'لسه' }}</td>
                            <td><a href="{{ route('dashboard.inspections.edit', $inspection) }}" class="btn btn-info btn-sm">إدارة ورفع التقرير</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">مفيش طلبات معاينة بعد.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div></section>
@endsection
