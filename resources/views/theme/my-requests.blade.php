@extends('theme.master')

@section('title', 'طلباتي')

@section('content')
    @php
        $statusLabels = [
            'new' => 'جديد',
            'contacted' => 'تم التواصل',
            'accepted' => 'مقبول',
            'rejected' => 'مرفوض',
        ];
    @endphp

    <section class="sk-wrap">
        <div class="sk-page-head">
            <p class="sk-eyebrow">حسابك</p>
            <h1 class="sk-h1">طلباتي</h1>
            <p class="sk-lead">طلبات التواصل اللي بعتها لأصحاب السكن، وحالة كل طلب فيهم.</p>
        </div>

        @if (session('success') ?: session('status'))
            <div class="sk-alert sk-alert--ok" role="status" style="margin-top:20px">
                {{ session('success') ?: session('status') }}
            </div>
        @endif

        @if ($requests->isNotEmpty())
            <div class="sk-requests">
                @foreach ($requests as $bookingRequest)
                    @php
                        $property = $bookingRequest->property;
                        $moveIn = $bookingRequest->move_in_date;
                        $moveIn = $moveIn instanceof \DateTimeInterface ? $moveIn->format('Y/m/d') : $moveIn;
                    @endphp
                    <article class="sk-request">
                        @if ($property && $property->images->first())
                            <img src="{{ asset($property->images->first()->image_path) }}"
                                 alt="صورة {{ $property->title }}" loading="lazy" width="300" height="225">
                        @else
                            <span class="sk-noimg"><i class="fa-solid fa-house" aria-hidden="true"></i></span>
                        @endif

                        <div>
                            @if ($property)
                                <h3>
                                    <a href="{{ route('theme.Property-details', ['id' => $property->id]) }}">{{ $property->title }}</a>
                                </h3>
                                <p class="sk-loc">
                                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $property->location }}
                                    · {{ number_format((float) $property->price) }} جنيه
                                </p>
                            @else
                                <h3>سكن ما بقاش معروض</h3>
                                <p class="sk-loc">السكن اللي طلبته اتشال من الموقع.</p>
                            @endif

                            <p class="sk-person sk-hint" style="margin:8px 0 0">
                                <x-user-avatar :user="Auth::user()" :size="26" /> <span>طلبك باسم {{ Auth::user()->name }}</span>
                            </p>

                            <ul class="sk-request-meta">
                                <li>
                                    <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                                    بعت الطلب يوم
                                    <span class="sk-ltr">{{ $bookingRequest->created_at?->format('Y/m/d') }}</span>
                                </li>
                                @if ($moveIn)
                                    <li>
                                        <i class="fa-solid fa-key" aria-hidden="true"></i>
                                        تاريخ الدخول اللي طلبته
                                        <span class="sk-ltr">{{ $moveIn }}</span>
                                    </li>
                                @endif
                                @if ($bookingRequest->phone)
                                    <li>
                                        <i class="fas fa-phone" aria-hidden="true"></i>
                                        رقمك اللي سيبته
                                        <span class="sk-ltr">{{ $bookingRequest->phone }}</span>
                                    </li>
                                @endif
                            </ul>

                            @if ($bookingRequest->message)
                                <p class="sk-request-msg">رسالتك: {{ $bookingRequest->message }}</p>
                            @endif
                        </div>

                        <span class="sk-status sk-status--{{ $bookingRequest->status }}">
                            {{ $statusLabels[$bookingRequest->status] ?? $bookingRequest->status }}
                        </span>
                    </article>
                @endforeach
            </div>
        @else
            <div class="sk-empty" style="margin:32px 0 72px">
                <i class="fa-regular fa-paper-plane" aria-hidden="true"></i>
                <h3>لسه ما بعتش أي طلب</h3>
                <p>افتح سكن يعجبك وابعت لمالكه طلب تواصل، وهتتابع حالته من هنا.</p>
                <a class="sk-btn" href="{{ route('theme.properties') }}">تصفح السكن</a>
            </div>
        @endif
    </section>
@endsection
