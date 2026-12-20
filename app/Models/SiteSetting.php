<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * إعدادات الموقع من لوحة التحكم.
 *
 * القيم بتتخزن هنا، وعند بداية كل طلب بتتركّب على config('site')
 * فكل الصفحات اللي بتقرا من الإعدادات أصلًا بتسمع التغيير على طول
 * من غير تعديل فيها. المفتاح اللي مش موجود هنا قيمته من .env زي ما هي.
 */
class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    /** تركيب المحفوظ على إعدادات الموقع الحالية */
    public static function applyToConfig(): void
    {
        $settings = static::query()->pluck('value', 'key');

        if ($settings->isEmpty()) {
            return;
        }

        if (filled($settings->get('phone'))) {
            $phone = self::localPhone((string) $settings->get('phone'));
            config([
                'site.phone' => $phone,
                'site.phone_international' => str_starts_with($phone, '0')
                    ? '+20'.substr($phone, 1)
                    : $phone,
            ]);
        }

        if (filled($settings->get('email'))) {
            config(['site.email' => trim((string) $settings->get('email'))]);
        }

        if (is_numeric($settings->get('inspection_fee')) && (float) $settings->get('inspection_fee') > 0) {
            config(['site.inspection_fee' => (float) $settings->get('inspection_fee')]);
        }

        if (filled($settings->get('university_name'))) {
            config(['site.university.name' => trim((string) $settings->get('university_name'))]);
        }

        if (is_numeric($settings->get('university_latitude'))) {
            config(['site.university.latitude' => (float) $settings->get('university_latitude')]);
        }

        if (is_numeric($settings->get('university_longitude'))) {
            config(['site.university.longitude' => (float) $settings->get('university_longitude')]);
        }
    }

    public static function saveMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }
    }

    /** موبايل مصري بأي صيغة بيرجع للصيغة المحلية بصفر البداية */
    public static function localPhone(string $phone): string
    {
        $phone = preg_replace('/[\s\-]/', '', trim($phone));

        if (str_starts_with($phone, '+20')) {
            return '0'.substr($phone, 3);
        }

        if (str_starts_with($phone, '0020')) {
            return '0'.substr($phone, 4);
        }

        return $phone;
    }
}
