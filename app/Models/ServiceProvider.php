<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceProvider extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'location',
        'address',
        'description',
        'phone',
        'email',
        'website',
        'logo',
        'cover_image',
        'latitude',
        'longitude',
        'opening_time',
        'closing_time',
        'working_days',
        'is_active',
        'is_featured',
        'rating',
    ];

    protected $casts = [
        'working_days' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
