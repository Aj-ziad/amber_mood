<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'vendor', 'description', 'price', 'compare_at_price',
        'stock', 'product_type', 'tags', 'category_id', 'shopify_id', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'tags' => 'array',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('position');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->orderBy('position');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getPrimaryImageUrlAttribute()
    {
        return $this->primaryImage?->src
            ?? 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=600&q=80';
    }

    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 2) . ' DH';
    }
}
