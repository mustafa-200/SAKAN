@extends('Dashboard.master')
@section('title', 'نظرة عامة')
@section('headName', 'نظرة عامة')
@section('pageName', 'لوحة التحكم')

@section('content')
    <section class="content">
        <div class="container-fluid">
            {{-- العدّادات الستة كما يمرّرها DashboardController@index فعلًا، لا غير.
                 حُذف سكريبت رسم بياني قديم كان في قسم لا يُعرض، ويبحث عن canvas
                 غير موجود، وبأرقام مخترعة [2, 1] لعقارات «للبيع/للإيجار». --}}
            {{-- النهاردة: اللي مستني قرار أو رد، من البيانات الحقيقية.
                 السطر اللي رقمه صفر ما بيظهرش، فدي قائمة شغل مش أرقام للزينة. --}}
            <section class="sk-today" aria-labelledby="sk-today-title">
                <div class="sk-today__head">
                    <h2 id="sk-today-title">النهاردة</h2>
                    <span class="sk-today__date" dir="ltr">{{ today()->format('Y/m/d') }}</span>
                </div>

                @if (empty($today))
                    <p class="sk-today__clean">
                        <i class="fas fa-check-circle" aria-hidden="true"></i>
                        مفيش حاجة مستنية قرار منك دلوقتي. الطلبات والبلاغات والمراجعات الجديدة هتظهر هنا أول ما توصل.
                    </p>
                @else
                    <ul class="sk-today__list">
                        @foreach ($today as $task)
                            <li>
                                <a href="{{ $task['url'] }}">
                                    <span class="sk-today__icon"><i class="fas {{ $task['icon'] }}" aria-hidden="true"></i></span>
                                    <span class="sk-today__count">{{ $task['count'] }}</span>
                                    <span class="sk-today__text">
                                        <b>{{ $task['label'] }}@if (isset($task['amount'])) — {{ number_format($task['amount'], 2) }} جنيه@endif</b>
                                        <small>{{ $task['note'] }}</small>
                                    </span>
                                    <i class="fas fa-arrow-left sk-today__go" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <div class="sk-stats">
                <article class="sk-stat">
                    <span class="sk-stat-icon"><i class="fas fa-home" aria-hidden="true"></i></span>
                    <strong>{{ $propertiesCount }}</strong>
                    <span>شقة وعقار منشور</span>
                    <a href="{{ route('properties') }}">إدارة العقارات <i class="fas fa-arrow-left" aria-hidden="true"></i></a>
                </article>

                <article class="sk-stat">
                    <span class="sk-stat-icon"><i class="fas fa-envelope" aria-hidden="true"></i></span>
                    <strong>{{ $contactsCount }}</strong>
                    <span>طلب تواصل وارد</span>
                    <a href="{{ route('contact') }}">مراجعة الطلبات <i class="fas fa-arrow-left" aria-hidden="true"></i></a>
                </article>

                <article class="sk-stat">
                    <span class="sk-stat-icon"><i class="fas fa-briefcase" aria-hidden="true"></i></span>
                    <strong>{{ $servicesCount }}</strong>
                    <span>خدمة في المدينة</span>
                    <a href="{{ route('services.index') }}">إدارة الخدمات <i class="fas fa-arrow-left" aria-hidden="true"></i></a>
                </article>

                <article class="sk-stat">
                    <span class="sk-stat-icon"><i class="fas fa-user-tie" aria-hidden="true"></i></span>
                    <strong>{{ $ownersCount }}</strong>
                    <span>مالك مسجّل</span>
                    <a href="{{ route('owners.index') }}">إدارة المالكين <i class="fas fa-arrow-left" aria-hidden="true"></i></a>
                </article>

                <article class="sk-stat">
                    <span class="sk-stat-icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></span>
                    <strong>{{ $placesCount }}</strong>
                    <span>مكان مميز</span>
                    <a href="{{ route('places.index') }}">إدارة الأماكن <i class="fas fa-arrow-left" aria-hidden="true"></i></a>
                </article>

                <article class="sk-stat">
                    <span class="sk-stat-icon"><i class="fas fa-users" aria-hidden="true"></i></span>
                    <strong>{{ $usersCount }}</strong>
                    <span>حساب مستخدم</span>
                    <a href="{{ route('users.index') }}">إدارة المستخدمين <i class="fas fa-arrow-left" aria-hidden="true"></i></a>
                </article>
            </div>

            <section class="sk-quick" aria-labelledby="sk-quick-title">
                <h2 id="sk-quick-title">إضافة سريعة</h2>
                <p>ابدأ من هنا بدل التنقّل بين القوائم. تذكّر: الشقة تحتاج مالكًا مسجّلًا وصورة واحدة على الأقل.</p>
                <div class="sk-quick-links">
                    <a href="{{ route('dashboard.properties.create') }}"><i class="fas fa-plus" aria-hidden="true"></i> شقة جديدة</a>
                    <a href="{{ route('owners.create') }}"><i class="fas fa-plus" aria-hidden="true"></i> مالك</a>
                    <a href="{{ route('services.create') }}"><i class="fas fa-plus" aria-hidden="true"></i> خدمة</a>
                    <a href="{{ route('places.create') }}"><i class="fas fa-plus" aria-hidden="true"></i> مكان</a>
                    <a href="{{ route('user.create') }}"><i class="fas fa-plus" aria-hidden="true"></i> مستخدم</a>
                </div>
            </section>
        </div>
    </section>
@endsection
