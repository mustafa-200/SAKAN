<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    protected $fillable = [
        'business_name', 'offer_text', 'student_discount', 'image_path',
        'link_url', 'phone', 'starts_on', 'ends_on', 'sort_order',
        'is_active', 'agreed_amount',
    ];

    protected $casts = [
        'starts_on' => 'date',
        'ends_on' => 'date',
        'is_active' => 'boolean',
        'agreed_amount' => 'decimal:2',
    ];

    /** الشغال دلوقتي بس: مشغّل، وبدأ، ولسه ما انتهاش */
    public function scopeLive($query)
    {
        return $query->where('is_active', true)
            ->whereDate('starts_on', '<=', today())
            ->whereDate('ends_on', '>=', today())
            ->orderBy('sort_order')->orderBy('id');
    }

    public function isLive(): bool
    {
        return $this->is_active
            && $this->starts_on->lte(today())
            && $this->ends_on->gte(today());
    }

    public function stateLabel(): string
    {
        if (! $this->is_active) {
            return 'موقوف';
        }
        if ($this->starts_on->gt(today())) {
            return 'لسه ما بدأش';
        }
        if ($this->ends_on->lt(today())) {
            return 'منتهي';
        }

        return 'شغال';
    }
}
