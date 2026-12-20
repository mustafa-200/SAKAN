@extends('owner.layout')
@section('title', 'طلبات الحجز')

@php
    $statuses = [
        'new' => 'جديد',
        'contacted' => 'تم التواصل',
        'accepted' => 'مقبول',
        'rejected' => 'مرفوض',
    ];
@endphp

@section('content')
    <div class="sk-owner-head">
        <div>
            <h1>طلبات الحجز اللي جات لك</h1>
            <p>كل طالب طلب شقة من شققك بيظهر هنا برقم تليفونه. كلّمه، وبعدها غيّر حالة الطلب عشان تفتكر وصلت معاه لفين.</p>
        </div>
    </div>

    @include('Dashboard.booking-requests.partials.filter', [
        'filterRoute' => 'owner.requests.index',
        'statuses' => $statuses,
    ])

    @forelse ($requests as $request)
        @php
            $status = array_key_exists($request->status, $statuses) ? $request->status : 'new';
            $moveIn = $request->move_in_date
                ? (is_object($request->move_in_date)
                    ? $request->move_in_date->format('Y-m-d')
                    : substr($request->move_in_date, 0, 10))
                : null;
        @endphp

        <article class="sk-request">
            <div class="sk-request__main">
                <div class="sk-request__top">
                    <h2 class="sk-person"><x-user-avatar :user="$request->user" :size="40" /> <span>{{ $request->user->name ?? 'طالب' }}</span></h2>
                    <span class="sk-badge sk-badge--{{ $status }}">{{ $statuses[$status] }}</span>
                </div>

                <p class="sk-request__property">
                    عاوز:
                    <strong>{{ $request->property->title ?? 'شقة محذوفة' }}</strong>
                    @if ($request->property)
                        <small>{{ $request->property->location }}</small>
                    @endif
                </p>

                <dl class="sk-request__facts">
                    @if ($moveIn)
                        <div>
                            <dt>عاوز يسكن من</dt>
                            <dd>{{ $moveIn }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt>بعت الطلب</dt>
                        <dd>{{ $request->created_at?->format('Y-m-d') }}</dd>
                    </div>
                </dl>

                @if ($request->message)
                    <p class="sk-request__message">«{{ $request->message }}»</p>
                @endif
            </div>

            <div class="sk-request__side">
                @if ($request->phone)
                    <a href="tel:{{ $request->phone }}" class="btn btn-primary sk-request__call">
                        <i class="fas fa-phone" aria-hidden="true"></i>
                        <span class="sk-ltr">{{ $request->phone }}</span>
                    </a>
                @endif

                <form action="{{ route('owner.requests.update', $request->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <label for="status-{{ $request->id }}">حالة الطلب</label>
                    <select id="status-{{ $request->id }}" name="status" class="form-control">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" {{ $status === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-secondary btn-sm">حفظ الحالة</button>
                </form>
            </div>
        </article>
    @empty
        <div class="sk-owner-empty">
            <i class="fas fa-calendar-check" aria-hidden="true"></i>
            <h2>{{ request('status') ? 'لا توجد طلبات بالحالة دي' : 'لسه ما جالكش طلبات حجز' }}</h2>
            <p>
                {{ request('status')
                    ? 'جرّب حالة تانية من اللي فوق، أو شوف كل الطلبات.'
                    : 'أول ما طالب يطلب شقة من شققك، اسمه ورقم تليفونه هيظهروا هنا.' }}
            </p>
            @if (request('status'))
                <a href="{{ route('owner.requests.index') }}" class="btn btn-primary">كل الطلبات</a>
            @else
                <a href="{{ route('owner.properties.index') }}" class="btn btn-primary">شوف شققك</a>
            @endif
        </div>
    @endforelse
@endsection
