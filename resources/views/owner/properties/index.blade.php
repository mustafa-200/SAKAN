@extends('owner.layout')
@section('title', 'شققي')

@php
    $unitTypes = ['apartment' => 'شقة كاملة', 'room' => 'غرفة', 'bed' => 'سرير', 'studio' => 'استوديو'];
    $genders = ['male' => 'طلاب فقط', 'female' => 'طالبات فقط', 'all' => 'طلاب وطالبات'];
@endphp

@section('content')
    <div class="sk-owner-head">
        <div>
            <h1>شققي</h1>
            <p>دي الشقق اللي منشورة باسمك في سكني. عدّل أي واحدة في أي وقت، ولو اتحجزت اقفل إتاحتها من التعديل.</p>
        </div>
        <a href="{{ route('owner.properties.create') }}" class="btn btn-primary">
            <i class="fas fa-plus" aria-hidden="true"></i> إضافة شقة
        </a>
    </div>

    @forelse ($properties as $property)
        @if ($loop->first)<div class="sk-owner-cards">@endif

        <article class="sk-owner-card">
            @if ($property->images->isNotEmpty())
                <img class="sk-owner-card__img" src="{{ asset($property->images->first()->image_path) }}"
                    alt="" loading="lazy">
            @else
                <div class="sk-owner-card__img sk-owner-card__img--none" aria-hidden="true">
                    <i class="fas fa-home"></i>
                </div>
            @endif

            <div class="sk-owner-card__body">
                <div class="sk-owner-card__top">
                    <h2>{{ $property->title }}</h2>
                    @if ($property->is_available)
                        <span class="sk-badge sk-badge--available">متاحة</span>
                    @else
                        <span class="sk-badge sk-badge--unavailable">غير متاحة</span>
                    @endif
                </div>

                @if ($property->isHidden())
                    <p class="sk-mod__details" style="margin:10px 0 0">
                        الشقة دي مخفية من الموقع بقرار الإدارة، والطلبة مش شايفينها دلوقتي.
                        بياناتها وطلباتها زي ما هي. كلّم إدارة سكني عشان تعرف السبب وترجعها.
                    </p>
                @endif

                <p class="sk-owner-card__place">
                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $property->location }}
                </p>
                <p class="sk-owner-card__facts">
                    {{ $unitTypes[$property->unit_type] ?? 'شقة كاملة' }} ·
                    {{ $genders[$property->gender] ?? 'طلاب وطالبات' }} ·
                    {{ $property->rooms }} غرفة
                    @if ($property->is_furnished) · مفروشة @endif
                </p>
                <p class="sk-owner-card__price">
                    {{ number_format($property->price) }} جنيه <small>في الشهر</small>
                </p>

                @if (($property->booking_requests_count ?? 0) > 0)
                    <p class="sk-owner-card__requests">
                        <a href="{{ route('owner.requests.index') }}">
                            جالها {{ $property->booking_requests_count }} طلب حجز
                        </a>
                    </p>
                @endif

                <div class="sk-owner-card__actions">
                    <a href="{{ route('owner.properties.edit', $property->id) }}" class="btn btn-primary btn-sm">تعديل</a>
                    <form action="{{ route('owner.properties.destroy', $property->id) }}" method="POST"
                        data-confirm="حذف شقة «{{ $property->title }}» نهائيًا؟ هتختفي من الموقع ولا يمكن التراجع.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                    </form>
                </div>
            </div>
        </article>

        @if ($loop->last)</div>@endif
    @empty
        <div class="sk-owner-empty">
            <i class="fas fa-home" aria-hidden="true"></i>
            <h2>لسه ما عندكش شقق منشورة</h2>
            <p>أضف أول شقة بصورها ومكانها على الخريطة، والطلاب هيشوفوها في الموقع على طول.</p>
            <a href="{{ route('owner.properties.create') }}" class="btn btn-primary">إضافة أول شقة</a>
        </div>
    @endforelse
@endsection
