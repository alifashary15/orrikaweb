<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = ['order_id', 'client_id', 'artist_id', 'service_id', 'rating', 'comment'];

    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function client(): BelongsTo { return $this->belongsTo(User::class, 'client_id'); }
    public function artist(): BelongsTo { return $this->belongsTo(User::class, 'artist_id'); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
}
