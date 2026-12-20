<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar_path',
        
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // رابط صورة المستخدم، أو فاضي لو لسه ما رفعش صورة
    public function avatarUrl(): ?string
    {
        return $this->avatar_path ? asset('storage/'.$this->avatar_path) : null;
    }

    // أول حرف من الاسم، بيظهر مكان الصورة لحد ما يرفع واحدة
    public function avatarInitial(): string
    {
        $name = trim((string) $this->name);

        return $name === '' ? '؟' : mb_strtoupper(mb_substr($name, 0, 1));
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoriteProperties()
    {
        return $this->belongsToMany(Property::class, 'favorites')->withTimestamps();
    }

    public function bookingRequests()
    {
        return $this->hasMany(BookingRequest::class);
    }

    // سجل المالك المربوط بالحساب ده، لو الحساب مالك
    public function owner()
    {
        return $this->hasOne(Owner::class);
    }

    public function siteNotifications()
    {
        return $this->hasMany(SiteNotification::class)->latest();
    }

    public function unreadNotificationsCount(): int
    {
        return $this->siteNotifications()->whereNull('read_at')->count();
    }

    public function reviews()
    {
        return $this->hasMany(PropertyReview::class);
    }

    public function roommateProfile()
    {
        return $this->hasOne(RoommateProfile::class);
    }
}
