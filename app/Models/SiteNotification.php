<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteNotification extends Model
{
    protected $fillable = ['user_id', 'type', 'title', 'body', 'url', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function send(?User $user, string $type, string $title, ?string $body = null, ?string $url = null): void
    {
        if (! $user) {
            return;
        }

        $user->siteNotifications()->create([
            'type' => $type, 'title' => $title, 'body' => $body, 'url' => $url,
        ]);
    }
}
