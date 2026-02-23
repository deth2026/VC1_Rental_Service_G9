<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'category_id',
        'type',
        'brand',
        'model',
        'year',
        'price_per_day',
        'fuel_type',
        'transmission',
        'status',
        'image_url',
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'year' => 'integer',
        'status' => 'string',
        'fuel_type' => 'string',
        'transmission' => 'string',
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
