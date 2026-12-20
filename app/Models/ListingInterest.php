<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListingInterest extends Model
{
    public const STATUSES = ['new', 'contacted', 'accepted', 'rejected'];

    public const STATUS_LABELS = [
        'new' => 'جديد', 'contacted' => 'تم التواصل',
        'accepted' => 'مقبول', 'rejected' => 'مرفوض',
    ];

    protected $fillable = [
        'user_id', 'property_id', 'vacant_bed_id', 'kind', 'phone', 'message', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function bed()
    {
        return $this->belongsTo(VacantBed::class, 'vacant_bed_id');
    }

    public function kindLabel(): string
    {
        return $this->kind === 'bed' ? 'سرير فاضي' : 'شقة هتفضى قريب';
    }
}
