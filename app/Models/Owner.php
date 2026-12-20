<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'address', 'phone', 'user_id'];

    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    // حساب الدخول المربوط بالمالك، لو موجود
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
