<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'username', 'email', 'password', 'role', 'bio', 'avatar_path'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function isArtist(): bool { return $this->role === 'artist'; }
    public function isClient(): bool { return $this->role === 'client'; }

    public function services(): HasMany { return $this->hasMany(Service::class); }
    public function clientOrders(): HasMany { return $this->hasMany(Order::class, 'client_id'); }
    public function artistOrders(): HasMany { return $this->hasMany(Order::class, 'artist_id'); }

    /** Review yang diterima artist. */
    public function reviewsReceived(): HasMany { return $this->hasMany(Review::class, 'artist_id'); }
    public function portfolioItems(): HasMany { return $this->hasMany(PortfolioItem::class); }

    public function getInitialAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 1));
    }
}
