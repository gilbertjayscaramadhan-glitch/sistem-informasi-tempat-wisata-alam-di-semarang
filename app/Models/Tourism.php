<?php

namespace App\Models;

use Database\Factories\TourismFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tourism extends Model
{
    /** @use HasFactory<TourismFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'district',
        'address',
        'description',
        'opening_hours',
        'ticket_price',
        'image_url',
        'gallery',
        'map_url',
        'is_popular',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'ticket_price' => 'decimal:2',
            'is_popular' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
