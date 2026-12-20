@extends('Dashboard.master')
@section('title', 'طلبات الحجز')
@section('headName', 'طلبات الحجز')
@section('pageName', 'لوحة التحكم')

@php
    $statuses = [
        'new' => 'جديد',
        'contacted' => 'تم التواصل',
        'accepted' => 'مقبول',
        'rejected' => 'مرفوض',
    ];
@endphp

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">طلبات حجز الطلاب</h3>
                </div>

                <div class="card-body">
                    @include('Dashboard.booking-requests.partials.filter', [
                        'filterRoute' => 'dashboard.booking-requests.index',
                        'statuses' => $statuses,
                    ])

                    <table id="bookingRequestsTable" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th scope="col">الطالب</th>
                                <th scope="col">الشقة</th>
                                <th scope="col">رقم الهاتف</th>
                                <th scope="col">تاريخ السكن</th>
                                <th scope="col">الرسالة</th>
                                <th scope="col">تاريخ الطلب</th>
                                <th scope="col">الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($requests as $request)
                                @php
                                    $status = array_key_exists($request->status, $statuses) ? $request->status : 'new';
                                    // التاريخ قد يأتي كائنًا أو نصًا حسب تحويلات النموذج
                                    $moveIn = $request->move_in_date
                                        ? (is_object($request->move_in_date)
                                            ? $request->move_in_date->format('Y-m-d')
                                            : substr($request->move_in_date, 0, 10))
                                        : null;
                                @endphp
                                <tr>
                                    <td>
                                        <span class="sk-person"><x-user-avatar :user="$request->user" :size="34" /> <strong>{{ $request->user->name ?? 'طالب محذوف' }}</strong></span>
                                        @if ($request->user?->email)
                                            <small class="sk-cell-sub sk-ltr">{{ $request->user->email }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($request->property)
                                            <a href="{{ route('dashboard.properties.edit', $request->property->id) }}">{{ $request->property->title }}</a>
                                            <small class="sk-cell-sub">{{ $request->property->location }}</small>
                                        @else
                                            شقة محذوفة
                                        @endif
                                    </td>
                                    <td>
                                        @if ($request->phone)
                                            <a class="sk-ltr" href="tel:{{ $request->phone }}">{{ $request->phone }}</a>
                                        @else
                                            غير متوفر
                                        @endif
                                    </td>
                                    <td>{{ $moveIn ?? '—' }}</td>
                                    <td class="sk-msg">{{ $request->message ?: '—' }}</td>
                                    <td>{{ $request->created_at?->format('Y-m-d') }}</td>
                                    <td>
                                        <form action="{{ route('dashboard.booking-requests.update', $request->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <span class="sk-badge sk-badge--{{ $status }}">{{ $statuses[$status] }}</span>
                                            <label class="sr-only" for="status-{{ $request->id }}">
                                                تغيير حالة طلب {{ $request->user->name ?? 'الطالب' }}
                                            </label>
                                            <select id="status-{{ $request->id }}" name="status"
                                                class="form-control form-control-sm mt-2" onchange="this.form.submit()">
                                                @foreach ($statuses as $value => $label)
                                                    <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr class="sk-empty">
                                    <td colspan="7">
                                        {{ request('status')
                                            ? 'لا توجد طلبات بالحالة دي.'
                                            : 'لا توجد طلبات حجز حتى الآن. أول طالب يطلب شقة من الموقع سيظهر طلبه هنا.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    @if (method_exists($requests, 'links'))
                        {{ $requests->links() }}
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
