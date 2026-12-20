@extends('Dashboard.master')
@section('title', 'الإعلانات وعروض الطلبة')
@section('headName', 'الإعلانات وعروض الطلبة')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content"><div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">إعلانات المحلات والمطاعم</h3>
                <div class="card-tools"><a href="{{ route('dashboard.ads.create') }}" class="btn btn-primary btn-sm">إعلان جديد</a></div>
            </div>
            <div class="card-body">
                <p class="text-muted">الشغال بس بيظهر في سلايدر الرئيسية وصفحة عروض الطلبة. المشاهدة ظهور الإعلان في تحميل صفحة، والدوسة ضغطة حقيقية على زرار العرض، فتقدر توري الأرقام دي للمعلن زي ما هي.</p>
                <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead><tr>
                        <th>الصورة</th><th>المحل أو المطعم</th><th>العرض</th><th>الحالة</th>
                        <th>من</th><th>لحد</th><th>الترتيب</th><th>مشاهدات</th><th>دوسات</th>
                        <th>المتفق عليه</th><th>الإجراءات</th>
                    </tr></thead>
                    <tbody>
                    @forelse ($ads as $ad)
                        <tr>
                            <td>@if ($ad->image_path)<img src="{{ asset('storage/'.$ad->image_path) }}" alt="" style="width:80px;height:50px;object-fit:cover;border-radius:4px">@else — @endif</td>
                            <td style="min-width:140px"><b>{{ $ad->business_name }}</b>@if ($ad->phone)<br><span dir="ltr">{{ $ad->phone }}</span>@endif</td>
                            <td style="min-width:190px">{{ $ad->offer_text }}@if ($ad->student_discount)<br><b>{{ $ad->student_discount }}</b>@endif</td>
                            <td><span class="badge badge-{{ $ad->isLive() ? 'success' : 'secondary' }}">{{ $ad->stateLabel() }}</span></td>
                            <td dir="ltr">{{ $ad->starts_on->format('Y/m/d') }}</td>
                            <td dir="ltr">{{ $ad->ends_on->format('Y/m/d') }}</td>
                            <td>{{ $ad->sort_order }}</td>
                            <td><b>{{ number_format($ad->views_count) }}</b></td>
                            <td><b>{{ number_format($ad->clicks_count) }}</b></td>
                            <td>{{ $ad->agreed_amount !== null ? number_format((float) $ad->agreed_amount).' جنيه' : '—' }}</td>
                            <td>
                                <a href="{{ route('dashboard.ads.edit', $ad) }}" class="btn btn-info btn-sm">تعديل</a>
                                <form action="{{ route('dashboard.ads.destroy', $ad) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('تمسح الإعلان وعدّاداته؟')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="11" class="text-center">مفيش إعلانات بعد، والرئيسية شغالة عادي من غير سلايدر.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div></section>
@endsection
