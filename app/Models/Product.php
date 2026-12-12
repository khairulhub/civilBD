<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'category_id',
        'brand',
        'grade',
        'unit',
        'unit_price',
        'old_price',
        'stock',
        'images',
        'videos',
        'rating',
        'rating_count',
        'sold',
        'active'
    ];

    // Default values for JSON columns
    protected $attributes = [
        'images' => '[]',
        'videos' => '[]',
    ];

    protected $casts = [
        'images' => 'array',
        'videos' => 'array',
        'active' => 'boolean',
        'unit_price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function materialLogs(): HasMany
    {
        return $this->hasMany(MaterialLog::class);
    }

    public function dealerAssignments(): HasMany
    {
        return $this->hasMany(DealerAssignment::class);
    }

    public function dealerSaleItems(): HasMany
    {
        return $this->hasMany(DealerSaleItem::class);
    }

    public function recalculateRating(): void
    {
        $this->rating_count = $this->reviews()->count();

        $this->rating = $this->rating_count > 0
            ? round($this->reviews()->avg('rating'), 2)
            : 0;

        $this->save();
    }
}
