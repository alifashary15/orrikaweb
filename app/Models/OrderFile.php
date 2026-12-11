<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class OrderFile extends Model
{
    protected $fillable = ['order_id', 'user_id', 'type', 'path', 'public_id', 'original_name', 'note'];

    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function getUrlAttribute(): string
    {
        return $this->path; // URL Cloudinary
    }

    public function isImage(): bool
    {
        return in_array(strtolower(pathinfo($this->path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp']);
    }

    public function typeLabel(): string
    {
        return ['reference' => 'Referensi', 'sketch' => 'Sketsa / progres', 'final' => 'Hasil final'][$this->type] ?? $this->type;
    }
}
