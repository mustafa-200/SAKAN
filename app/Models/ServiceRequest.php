<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** طلب طالب لخدمة، وبيتسجل عميلًا جايًا من سكني لمقدم الخدمة */
class ServiceRequest extends Model
{
    public const STATUSES = [
        'new' => 'جديد',
        'contacted' => 'اتكلمنا معاه',
        'completed' => 'تم',
        'cancelled' => 'اتلغى',
    ];

    protected $fillable = [
        'user_id', 'service_provider_id', 'phone', 'details',
        'preferred_date', 'status', 'job_value', 'commission_amount',
        'commission_collected',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'job_value' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'commission_collected' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function provider()
    {
        return $this->belongsTo(ServiceProvider::class, 'service_provider_id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
