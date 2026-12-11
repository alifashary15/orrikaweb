<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    public const CATEGORIES = ['Half body', 'Full body', 'Chibi', 'Emote', 'Sampul', 'Fanart', 'Lainnya'];

    protected $fillable = ['user_id', 'title', 'category', 'description', 'price', 'delivery_days', 'max_revisions', 'is_open', 'cover_path', 'cover_public_id'];

    protected $casts = ['is_open' => 'boolean'];

    public function artist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Tambahkan reviews_avg_rating dan reviews_count (dipakai kartu layanan). */
    public function scopeWithRating(Builder $q): Builder
    {
        return $q->withAvg('reviews', 'rating')->withCount('reviews');
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_path ?: null; // berisi URL Cloudinary
    }

    public function getGradientAttribute(): string
    {
        return 'o-g' . (($this->id % 6) + 1);
    }

    public function getPriceFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
