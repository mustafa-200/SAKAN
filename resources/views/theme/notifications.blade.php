@extends('theme.master')

@section('title', 'إشعاراتي')

@section('content')
    <section class="sk-wrap" style="padding-bottom:72px">
        <div class="sk-page-head">
            <p class="sk-eyebrow">حسابك على سكني</p>
            <h1 class="sk-h1">إشعاراتي</h1>
            <p class="sk-lead">هنا تعرف على طول لما حالة طلبك تتغير، أو يوصلك طلب جديد على شقتك.</p>
        </div>

        @if (session('success'))
            <div class="sk-alert sk-alert--ok" role="status">{{ session('success') }}</div>
        @endif

        @if ($notifications->isNotEmpty())
            <form method="POST" action="{{ route('notifications.read-all') }}" style="margin-bottom:16px">
                @csrf
                <button class="sk-btn sk-btn--ghost" type="submit">علّم الكل كمقروء</button>
            </form>

            <div class="sk-notes">
                @foreach ($notifications as $notification)
                    <article class="sk-note @unless ($notification->read_at) is-new @endunless">
                        <span class="sk-note-icon"><i class="fa-regular fa-bell" aria-hidden="true"></i></span>
                        <div>
                            <b>{{ $notification->title }}</b>
                            @if ($notification->body)<p>{{ $notification->body }}</p>@endif
                            <p class="sk-hint">{{ $notification->created_at->locale('ar')->diffForHumans() }}@unless ($notification->read_at) · جديد @endunless</p>
                        </div>
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <input type="hidden" name="go" value="1">
                            <button class="sk-btn sk-btn--ghost" type="submit">{{ $notification->url ? 'شوفه' : 'تمام' }}</button>
                        </form>
                    </article>
                @endforeach
            </div>

            @include('theme.partials.pagination', ['paginator' => $notifications])
        @else
            <div class="sk-empty">
                <i class="fa-regular fa-bell" aria-hidden="true"></i>
                <h3>مفيش إشعارات لسه</h3>
                <p>أول ما حالة طلب ليك تتغير هتلاقيها هنا.</p>
                <a class="sk-btn" href="{{ route('theme.properties') }}">شوف السكن المتاح</a>
            </div>
        @endif
    </section>
@endsection
