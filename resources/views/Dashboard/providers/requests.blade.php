@extends('Dashboard.master')
@section('title', 'طلبات الخدمة')
@section('headName', 'طلبات الخدمة')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content"><div class="container-fluid">
        @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">عملاء جايين من سكني</h3>
                <div class="card-tools"><a href="{{ route('dashboard.providers.index') }}" class="btn btn-secondary btn-sm">المقدمون والعمولات</a></div>
            </div>
            <div class="card-body">
                <p class="text-muted">بيانات الطالب هنا للإدارة، وبتوصل لمقدم الخدمة في حدود طلبه هو بس. لما الشغلانة تتم دخّل قيمتها الفعلية والعمولة هتتحسب وتثبت.</p>
                <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead><tr>
                        <th>الطالب</th><th>الخدمة والمقدم</th><th>الطلب</th><th>الحالة وقيمة الشغلانة</th><th>العمولة</th>
                    </tr></thead>
                    <tbody>
                    @forelse ($requests as $req)
                        <tr>
                            <td><b>{{ $req->user->name }}</b><br><span dir="ltr">{{ $req->phone }}</span>
                                <br><small class="text-muted" dir="ltr">{{ $req->created_at->format('Y/m/d') }}</small></td>
                            <td>{{ $req->provider->categoryLabel() }}<br><b>{{ $req->provider->name }}</b>
                                <br><span dir="ltr">{{ $req->provider->phone }}</span>
                                <br><small>{{ $req->provider->commissionLabel() }}</small></td>
                            <td>{{ $req->details }}
                                @if ($req->preferred_date)<br><small>اليوم المناسب: <span dir="ltr">{{ $req->preferred_date->format('Y/m/d') }}</span></small>@endif</td>
                            <td style="min-width:250px">
                                <form method="POST" action="{{ route('dashboard.service-requests.update', $req) }}">
                                    @csrf @method('PATCH')
                                    <select name="status" class="form-control mb-2" aria-label="حالة الطلب">
                                        @foreach (\App\Models\ServiceRequest::STATUSES as $key => $label)
                                            <option value="{{ $key }}" @selected($req->status === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <input type="number" step="0.01" min="0" name="job_value" class="form-control mb-2"
                                           placeholder="قيمة الشغلانة بالجنيه" value="{{ $req->job_value }}" aria-label="قيمة الشغلانة">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="checkbox" class="custom-control-input" id="collected-{{ $req->id }}"
                                               name="commission_collected" value="1" @checked($req->commission_collected)>
                                        <label class="custom-control-label" for="collected-{{ $req->id }}">العمولة اتحصلت</label>
                                    </div>
                                    <button class="btn btn-primary btn-sm">حفظ</button>
                                </form>
                            </td>
                            <td>
                                @if ($req->commission_amount !== null)
                                    <b>{{ number_format((float) $req->commission_amount, 2) }} جنيه</b>
                                    <br><small>{{ $req->commission_collected ? 'اتحصلت' : 'مستحقة' }}</small>
                                @else
                                    لسه، الطلب ما تمش
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">مفيش طلبات خدمة بعد.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div></section>
@endsection
