<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    public const GENDERS = ['male', 'female', 'all'];
    public const UNIT_TYPES = ['apartment', 'room', 'bed', 'studio'];

    protected $table = 'properties';

    protected $fillable = [
        'title',
        'description',
        'location',
        'price',
        'owner_id',
        'rooms',
        'bathroom',
        'tenants',
        'gender',
        'unit_type',
        'is_available',
        'is_furnished',
        'deposit',
        'latitude',
        'longitude',
        'vacant_from', 'nightly_price', 'weekly_price',
        'has_supervisor', 'has_security_gate', 'house_rules',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_furnished' => 'boolean',
        'deposit' => 'decimal:2',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'vacant_from' => 'date',
        'hidden_at' => 'datetime',
        'has_supervisor' => 'boolean',
        'has_security_gate' => 'boolean',
    ];

    public function images()
    {
        return $this->hasMany(PropertyImage::class)->withoutGlobalScopes();
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function bookingRequests()
    {
        return $this->hasMany(BookingRequest::class);
    }

    public function vacantBeds()
    {
        return $this->hasMany(VacantBed::class);
    }

    public function videoTours()
    {
        return $this->hasMany(VideoTour::class);
    }

    public function shortStays()
    {
        return $this->hasMany(ShortStay::class);
    }

    /**
     * التقييمات الظاهرة للطالب بس.
     * التقييم المخفي بيختفي من العرض ومن المتوسط ومن العدد مرة واحدة،
     * لأن كلهم بيقروا من العلاقة دي.
     */
    public function reviews()
    {
        return $this->hasMany(PropertyReview::class)->whereNull('hidden_at')->latest();
    }

    /** كل التقييمات بما فيها المخفي، للإدارة بس */
    public function allReviews()
    {
        return $this->hasMany(PropertyReview::class)->latest();
    }

    public function isHidden(): bool
    {
        return $this->hidden_at !== null;
    }

    /**
     * اللي يظهر للطالب والزائر والمساعد.
     * مش نطاق عام على النموذج عمدًا: اللوحة والمالك والطلبات القديمة
     * لازم يفضلوا شايفين الشقة المخفية، فالإخفاء بيتحط في استعلامات
     * الموقع العام بس.
     */
    public function scopeVisible($query)
    {
        return $query->whereNull('properties.hidden_at');
    }

    public function averageRating(): ?float
    {
        if (isset($this->attributes['reviews_avg_rating'])) {
            $average = $this->attributes['reviews_avg_rating'];
        } elseif ($this->relationLoaded('reviews')) {
            $average = $this->reviews->avg('rating');
        } else {
            $average = $this->reviews()->avg('rating');
        }

        return $average === null ? null : round((float) $average, 1);
    }

    public function reviewsCount(): int
    {
        if (isset($this->attributes['reviews_count'])) {
            return (int) $this->attributes['reviews_count'];
        }

        return $this->relationLoaded('reviews') ? $this->reviews->count() : $this->reviews()->count();
    }

    public function hasCoordinates(): bool
    {
        return is_numeric($this->latitude) && is_numeric($this->longitude)
            && ! ((float) $this->latitude === 0.0 && (float) $this->longitude === 0.0);
    }

    /**
     * البعد عن الجامعة بالكيلو، خط مستقيم من الإحداثيات.
     * تقريبي بطبيعته: الطريق الفعلي أطول دايمًا. شقة بلا إحداثيات
     * بترجع null، ومفيش رقم بيتخترع لها.
     */
    public function distanceToUniversityKm(): ?float
    {
        if (! $this->hasCoordinates()) {
            return null;
        }

        $university = config('site.university');
        $lat1 = deg2rad((float) $this->latitude);
        $lat2 = deg2rad((float) $university['latitude']);
        $dLat = $lat2 - $lat1;
        $dLng = deg2rad((float) $university['longitude'] - (float) $this->longitude);

        $a = sin($dLat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dLng / 2) ** 2;

        return round(6371 * 2 * asin(min(1, sqrt($a))), 2);
    }

    public function distanceLabel(): ?string
    {
        $km = $this->distanceToUniversityKm();
        if ($km === null) {
            return null;
        }

        return $km < 1
            ? 'حوالي '.(int) round($km * 1000 / 50) * 50 .' متر من الجامعة'
            : 'حوالي '.rtrim(rtrim(number_format($km, 1), '0'), '.').' كم من الجامعة';
    }

    /** وقت وصول تقريبي: مشي للقريب، ومواصلات جوه المدينة للبعيد */
    public function travelLabel(): ?string
    {
        $km = $this->distanceToUniversityKm();
        if ($km === null) {
            return null;
        }

        // الطريق أطول من الخط المستقيم بحوالي التلت في مدينة زي بني سويف
        $road = $km * 1.3;
        if ($road <= 1.6) {
            return 'حوالي '.max(2, (int) round($road / 5 * 60)).' دقيقة مشي';
        }

        return 'حوالي '.max(5, (int) round($road / 25 * 60)).' دقيقة بالمواصلات';
    }

    /** الأقرب للجامعة الأول، واللي بلا إحداثيات في الآخر */
    public function scopeNearestToUniversity($query)
    {
        $university = config('site.university');

        return $query
            ->orderByRaw('latitude IS NULL OR longitude IS NULL')
            ->orderByRaw(
                '((latitude - ?) * (latitude - ?) + (longitude - ?) * (longitude - ?) * 0.76)',
                [$university['latitude'], $university['latitude'], $university['longitude'], $university['longitude']]
            );
    }
}
