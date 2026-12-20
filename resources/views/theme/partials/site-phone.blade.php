{{-- رقم الموقع من الإعدادات بس، عشان ما يبقاش في رقم مختلف في كل صفحة --}}
@php
    $sitePhone = trim((string) config('site.phone'));
    $sitePhoneTel = trim((string) (config('site.phone_international') ?: config('site.phone_tel')));

    if ($sitePhone !== '' && $sitePhoneTel === '') {
        // صيغة دولية من الرقم المحلي: نشيل المسافات، وصفر البداية يبقى كود مصر
        $digits = preg_replace('/[^\d+]/', '', $sitePhone);
        $sitePhoneTel = match (true) {
            str_starts_with($digits, '+') => $digits,
            str_starts_with($digits, '00') => '+' . substr($digits, 2),
            str_starts_with($digits, '20') => '+' . $digits,
            str_starts_with($digits, '0') => '+20' . substr($digits, 1),
            default => $digits,
        };
    }
@endphp
@if ($sitePhone !== '')
    <li>
        <i class="fas fa-phone" aria-hidden="true"></i>
        <a class="sk-ltr" href="tel:{{ $sitePhoneTel }}">{{ $sitePhone }}</a>
    </li>
@endif
