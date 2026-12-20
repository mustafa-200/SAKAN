@extends('Dashboard.master')
@section('title', 'الإعلانات والأرباح')
@section('headName', 'الإعلانات والأرباح')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content"><div class="container-fluid">
        <p class="text-muted">الطالب والمالك ببلاش. الدخل من المعلنين وعمولات مقدمي الخدمة والمعاينة الاختيارية، والأرقام دي محاسبة مسجلة هنا والتحصيل بره الموقع.</p>

        <div class="row">
            <div class="col-md-3"><div class="card"><div class="card-body">
                <small class="text-muted">إعلانات شغالة</small>
                <h3>{{ $adsLive }}</h3>
                <p class="mb-0">قيم متفق عليها: <b>{{ number_format($adsAgreed) }} جنيه</b></p>
            </div></div></div>
            <div class="col-md-3"><div class="card"><div class="card-body">
                <small class="text-muted">عملاء خدمات من سكني</small>
                <h3>{{ $serviceClients }}</h3>
                <p class="mb-0">عمولة مستحقة: <b>{{ number_format($commissionDue, 2) }} جنيه</b></p>
            </div></div></div>
            <div class="col-md-3"><div class="card"><div class="card-body">
                <small class="text-muted">عمولات اتحصلت</small>
                <h3>{{ number_format($commissionCollected, 2) }} جنيه</h3>
                <p class="mb-0">من طلبات تمت واتعلم عليها</p>
            </div></div></div>
            <div class="col-md-3"><div class="card"><div class="card-body">
                <small class="text-muted">معاينات خلصت</small>
                <h3>{{ $inspectionsDone }}</h3>
                <p class="mb-0">قيمتها: <b>{{ number_format($inspectionsFees) }} جنيه</b> · ولسه {{ $inspectionsOpen }} مفتوحة</p>
            </div></div></div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">الإعلانات وعدّاداتها</h3>
                <div class="card-tools"><a href="{{ route('dashboard.ads.index') }}" class="btn btn-primary btn-sm">إدارة الإعلانات</a></div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead><tr><th>المعلن</th><th>الحالة</th><th>لحد</th><th>مشاهدات</th><th>دوسات</th><th>المتفق عليه</th></tr></thead>
                    <tbody>
                    @forelse ($ads as $ad)
                        <tr>
                            <td><b>{{ $ad->business_name }}</b><br><small>{{ $ad->offer_text }}</small></td>
                            <td>{{ $ad->stateLabel() }}</td>
                            <td dir="ltr">{{ $ad->ends_on->format('Y/m/d') }}</td>
                            <td><b>{{ number_format($ad->views_count) }}</b></td>
                            <td><b>{{ number_format($ad->clicks_count) }}</b></td>
                            <td>{{ $ad->agreed_amount !== null ? number_format((float) $ad->agreed_amount).' جنيه' : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">مفيش إعلانات بعد.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">مقدمو الخدمة والعمولة المستحقة</h3>
                <div class="card-tools"><a href="{{ route('dashboard.providers.index') }}" class="btn btn-primary btn-sm">إدارة المقدمين</a></div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead><tr><th>المقدم</th><th>الاتفاق</th><th>عملاء</th><th>تم</th><th>مستحقة</th><th>اتحصلت</th></tr></thead>
                    <tbody>
                    @forelse ($providers as $provider)
                        <tr>
                            <td><b>{{ $provider->name }}</b><br><small>{{ $provider->categoryLabel() }}</small></td>
                            <td>{{ $provider->commissionLabel() }}</td>
                            <td>{{ $provider->requests_count }}</td>
                            <td>{{ $provider->completed_count }}</td>
                            <td><b>{{ number_format($provider->commission_due, 2) }} جنيه</b></td>
                            <td>{{ number_format($provider->commission_collected_sum, 2) }} جنيه</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">مفيش مقدمي خدمة بعد.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <a href="{{ route('dashboard.inspections.index') }}" class="btn btn-secondary btn-sm">المعاينات الموثقة</a>
            </div>
        </div>
    </div></section>
@endsection
