<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingRequest extends Model
{
    public const STATUSES = ['new', 'contacted', 'accepted', 'rejected'];

    // طلب لسه شغال، الطالب ما يبعتش طلب تاني لنفس الشقة وهو موجود
    public const OPEN_STATUSES = ['new', 'contacted', 'accepted'];

    protected $fillable = [
        'user_id', 'property_id', 'phone', 'move_in_date', 'message', 'status',
    ];

    protected $casts = [
        'move_in_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public const STATUS_LABELS = [
        'new' => 'جديد',
        'contacted' => 'تم التواصل',
        'accepted' => 'مقبول',
        'rejected' => 'مرفوض',
    ];

    /** تغيير الحالة من مكان واحد، عشان الطالب يوصله إشعار دايمًا */
    public function changeStatus(string $status): void
    {
        if ($this->status === $status) {
            return;
        }

        $this->update(['status' => $status]);
        $this->loadMissing(['user', 'property']);

        SiteNotification::send(
            $this->user,
            'booking_status',
            'حالة طلبك بقت: '.(self::STATUS_LABELS[$status] ?? $status),
            $this->property?->title,
            route('booking-requests.index'),
        );
    }
}
