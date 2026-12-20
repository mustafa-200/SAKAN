<?php

namespace App\Services\Assistant;

/**
 * مزود فهم طلب المستخدم.
 *
 * الواجهة دي هي نقطة التبديل الوحيدة: المزود الحالي محلي وبيفهم العربي
 * من غير خدمة خارجية، ولو اتوصل نموذج خارجي بعدين هيطبق نفس الواجهة
 * ويرجع نفس شكل المعايير، من غير ما البحث أو الشات يتغيروا.
 */
interface UnderstandingProvider
{
    /**
     * @param  array<int, string>  $knownLocations  أماكن موجودة فعلًا في البيانات
     * @return array{intent: string, criteria: array<string, mixed>, adjustments: array<string, mixed>, keywords: array<int, string>}
     */
    public function understand(string $message, array $knownLocations = []): array;
}
