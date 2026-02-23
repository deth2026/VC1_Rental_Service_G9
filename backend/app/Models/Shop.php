<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'city_id',
        'name',
        'description',
        'address',
        'latitude',
        'longitude',
        'total_reviews',
        'status',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'total_reviews' => 'integer',
        'status' => 'string',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }

    public function histories()
    {
        return $this->hasMany(History::class);
    }
}
