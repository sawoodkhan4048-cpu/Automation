<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'title',
        'description',
        'price',
        'software_type',
        'file_path',
        'thumbnail',
        'tags',
        'is_active',
        'downloads',
        'rating',
        'reviews_count',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    /**
     * Get the seller that owns the product.
     */
    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * Get the orders for the product.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get the formatted price.
     */
    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price, 2);
    }

    /**
     * Get the software type label.
     */
    public function getSoftwareTypeLabelAttribute(): string
    {
        return match($this->software_type) {
            'n8n' => 'n8n',
            'make.com' => 'Make.com',
            'ai_agents' => 'AI Agents',
            'coding' => 'Coding',
            default => 'Unknown'
        };
    }

    /**
     * Scope to get only active products.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter by software type.
     */
    public function scopeBySoftwareType($query, $type)
    {
        return $query->where('software_type', $type);
    }
}