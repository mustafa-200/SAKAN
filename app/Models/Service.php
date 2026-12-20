<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'rating', 'location', 'image_path'];

    public function places()
    {
        return $this->belongsToMany(Place::class, 'place_service');
    }
}
