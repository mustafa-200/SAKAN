<?php

// رقم سكني في مكان واحد بدل ما يتكتب في كل صفحة برقم مختلف.
// الافتراضي هو الرقم اللي كان في الفوتر، ويتغير من .env من غير تعديل كود.
$phone = env('SITE_PHONE', '01002933171');

$international = env('SITE_PHONE_INTERNATIONAL')
    ?: (str_starts_with($phone, '0') ? '+20' . substr($phone, 1) : $phone);

return [
    'phone' => $phone,
    'phone_international' => $international,

    // بريد سكني اللي بيظهر في الفوتر وصفحة التواصل، في مكان واحد
    // بدل ما يتكتب بإيد في كل صفحة.
    'email' => env('SITE_EMAIL', 'sakani@gmail.com'),

    // اللي فوق ده الافتراضي من .env بس. أول ما الأدمن يحفظ من صفحة
    // إعدادات الموقع في اللوحة، المحفوظ في قاعدة البيانات بيتركّب
    // على القيم دي عند بداية كل طلب. شوف App\Models\SiteSetting.

    // جامعة بني سويف التكنولوجية، شارع النرجس شرق النيل.
    // النقطة دي هي مرجع حساب المسافة، وتتظبط من .env لو المدخل
    // اللي الطلبة بيستخدموه في حتة تانية.
    'university' => [
        'name' => env('UNIVERSITY_NAME', 'جامعة بني سويف التكنولوجية'),
        'latitude' => (float) env('UNIVERSITY_LATITUDE', 29.048338),
        'longitude' => (float) env('UNIVERSITY_LONGITUDE', 31.123941),
    ],
    // سعر المعاينة الموثقة الاختيارية، من مكان واحد بس.
    // الطالب بيدفعه بره الموقع لحد ما تتوصل بوابة دفع.
    'inspection_fee' => (float) env('INSPECTION_FEE', 150),
];
