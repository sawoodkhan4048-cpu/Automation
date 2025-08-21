<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'address',
        'city',
        'country',
        'phone',
        'software_expertise',
        'experience',
        'available_time_start',
        'available_time_end',
        'timezone',
        'hourly_rate',
        'is_available',
    ];

    protected $casts = [
        'software_expertise' => 'array',
        'is_available' => 'boolean',
        'hourly_rate' => 'decimal:2',
    ];

    /**
     * Get the user that owns the seller profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the products for the seller.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the seller's available time range.
     */
    public function getAvailableTimeRangeAttribute(): string
    {
        if ($this->available_time_start && $this->available_time_end) {
            return "{$this->available_time_start} - {$this->available_time_end}";
        }
        return 'Not specified';
    }

    /**
     * Check if seller is currently available.
     */
    public function isCurrentlyAvailable(): bool
    {
        if (!$this->is_available) {
            return false;
        }

        // Add logic to check current time against available time
        // This is a simplified version
        return true;
    }
}