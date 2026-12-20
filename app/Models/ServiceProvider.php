<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** مقدم خدمة بعد السكن متفق مع سكني على عمولة عملاء */
class ServiceProvider extends Model
{
    public const CATEGORIES = [
        'moving' => 'نقل عفش',
        'cleaning' => 'تنظيف',
        'internet' => 'نت وواي فاي',
        'maintenance' => 'صيانة وسباكة وكهربا',
        'food' => 'أكل للطلبة',
        'other' => 'خدمة تانية',
    ];

    protected $fillable = [
        'service_id', 'name', 'category', 'description', 'phone', 'area',
        'price_from', 'is_active', 'commission_type', 'commission_value',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price_from' => 'decimal:2',
        'commission_value' => 'decimal:2',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function requests()
    {
        return $this->hasMany(ServiceRequest::class)->latest();
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function commissionLabel(): string
    {
        return $this->commission_type === 'fixed'
            ? number_format((float) $this->commission_value).' جنيه لكل عميل تم'
            : rtrim(rtrim(number_format((float) $this->commission_value, 2), '0'), '.').'% من قيمة الشغلانة';
    }

    /**
     * عمولة شغلانة تمت. النسبة محتاجة قيمة الشغلانة، فمن غيرها
     * بترجع null ومفيش رقم بيتخترع.
     */
    public function commissionFor(?float $jobValue): ?float
    {
        if ($this->commission_type === 'fixed') {
            return round((float) $this->commission_value, 2);
        }

        return $jobValue === null
            ? null
            : round($jobValue * (float) $this->commission_value / 100, 2);
    }
}
