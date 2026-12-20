<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VacantBed extends Model
{
    protected $fillable = [
        'property_id', 'user_id', 'price', 'gender', 'residents_count',
        'residents_faculties', 'available_from', 'note', 'is_active',
    ];

    protected $casts = [
        'available_from' => 'date',
        'is_active' => 'boolean',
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

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function poster()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function interests()
    {
        return $this->hasMany(ListingInterest::class);
    }
}
