<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class VideoTour extends Model
{
    public const STATUSES = ['new', 'accepted', 'rejected'];

    public const STATUS_LABELS = [
        'new' => 'مستني الرد', 'accepted' => 'اتقبل', 'rejected' => 'اترفض',
    ];

    protected $fillable = [
        'user_id', 'property_id', 'scheduled_at', 'message', 'status', 'meeting_url',
    ];

    protected $casts = ['scheduled_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * القبول بيولد غرفة اجتماع مجانية باسم عشوائي طويل،
     * والرفض بيمسح أي رابط. الرابط ما بيظهرش إلا للطرفين.
     */
    public function changeStatus(string $status): void
    {
        $url = $this->meeting_url;
        if ($status === 'accepted' && ! $url) {
            $url = 'https://meet.jit.si/sakani-'.Str::lower(Str::random(28));
        }
        if ($status !== 'accepted') {
            $url = null;
        }
        $this->update(['status' => $status, 'meeting_url' => $url]);
    }
}
