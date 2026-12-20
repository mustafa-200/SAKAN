<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class ShortStay extends Model
{
    public const STATUSES = ['new', 'contacted', 'accepted', 'rejected'];

    public const STATUS_LABELS = [
        'new' => 'جديد', 'contacted' => 'تم التواصل',
        'accepted' => 'مقبول', 'rejected' => 'مرفوض',
    ];

    protected $fillable = [
        'user_id', 'property_id', 'check_in', 'check_out',
        'nights', 'total_price', 'phone', 'status',
    ];

    protected $casts = ['check_in' => 'date', 'check_out' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /** سعر الإقامة: أسابيع كاملة بسعر الأسبوع لو موجود، والباقي بالليلة */
    public static function priceFor(Property $property, int $nights): float
    {
        $nightly = (float) $property->nightly_price;
        if ($property->weekly_price && $nights >= 7) {
            $weeks = intdiv($nights, 7);

            return round($weeks * (float) $property->weekly_price
                + ($nights - $weeks * 7) * $nightly, 2);
        }

        return round($nights * $nightly, 2);
    }

    /** في حجز مقبول على نفس الوحدة بيتداخل مع التواريخ دي؟ */
    public static function hasAcceptedOverlap(int $propertyId, Carbon $in, Carbon $out, ?int $ignoreId = null): bool
    {
        return self::where('property_id', $propertyId)
            ->where('status', 'accepted')
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            // يوم الخروج نفسه فاضي للي بعده، فالتداخل صارم من الناحيتين
            ->where('check_in', '<', $out->toDateString())
            ->where('check_out', '>', $in->toDateString())
            ->exists();
    }
}
