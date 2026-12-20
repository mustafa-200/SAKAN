<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyReview extends Model
{
    protected $fillable = ['user_id', 'property_id', 'rating', 'comment', 'reviewed_at'];

    protected $casts = [
        'rating' => 'integer',
        'hidden_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function isHidden(): bool
    {
        return $this->hidden_at !== null;
    }

    /** ظهر على طول، ولسه مستني عين الأدمن في قائمة المراجعة */
    public function scopeAwaitingReview($query)
    {
        return $query->whereNull('reviewed_at')->whereNull('hidden_at');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
