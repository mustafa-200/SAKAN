{{-- وسوم السكن: النوع، ولمن، والمفروش. الحالة بتظهر هنا بس لو اتطلبت، لأن الكارت بيحطها على الصورة --}}
@php
    $unitLabels = [
        'apartment' => 'شقة',
        'room' => 'غرفة',
        'bed' => 'سرير',
        'studio' => 'استوديو',
    ];
    $genderLabels = [
        'male' => 'شباب',
        'female' => 'بنات',
        'all' => 'الكل',
    ];
@endphp
<ul class="sk-ptags">
    @if (!empty($withState))
        <li @class(['sk-ptag--alt' => !($property->is_available ?? true)])>
            {{ ($property->is_available ?? true) ? 'متاح' : 'غير متاح حاليًا' }}
        </li>
    @endif
    @isset($unitLabels[$property->unit_type])
        <li>{{ $unitLabels[$property->unit_type] }}</li>
    @endisset
    @isset($genderLabels[$property->gender])
        <li>{{ $genderLabels[$property->gender] }}</li>
    @endisset
    @if ($property->is_furnished)
        <li class="sk-ptag--alt">مفروش</li>
    @endif
</ul>
