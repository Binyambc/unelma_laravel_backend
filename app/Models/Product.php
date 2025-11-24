<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'name','category','sku','highlights','rating','image_url',
        'description',
        'price',
        'image',
        'is_featured',
        'is_active',
        'order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'rating'=>'decimal:1',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    protected $appends = ['image_local_url'];

    /**
     * Get the absolute URL for the product image.
     */
    public function getImageLocalUrlAttribute()
    {
        try {
            if (! $this->image) {
                return null;
            }

            // Always use asset() to ensure full URL with domain
            return asset('storage/'.$this->image);
        } catch (\Exception $e) {
            \Log::warning('Failed to generate image URL for product: '.$e->getMessage());

            return $this->image ? asset('storage/'.$this->image) : null;
        }
    }
}
