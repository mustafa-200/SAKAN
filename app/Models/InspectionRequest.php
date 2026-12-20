<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** طلب معاينة موثقة اختيارية، وتقريره لصاحبه بس */
class InspectionRequest extends Model
{
    public const STATUSES = [
        'new' => 'جديد',
        'scheduled' => 'اتحدد معاده',
        'done' => 'التقرير جاهز',
        'cancelled' => 'اتلغى',
    ];

    public const RESULTS = [
        'matched' => 'مطابقة للمعروض',
        'notes' => 'فيها ملاحظات',
    ];

    protected $fillable = [
        'user_id', 'property_id', 'phone', 'notes', 'fee', 'status',
        'result', 'report_notes', 'report_images', 'reported_at',
    ];

    protected $casts = [
        'fee' => 'decimal:2',
        'report_images' => 'array',
        'reported_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function resultLabel(): ?string
    {
        return $this->result ? (self::RESULTS[$this->result] ?? $this->result) : null;
    }
}
