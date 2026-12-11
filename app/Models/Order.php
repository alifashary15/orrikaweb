<?php

namespace App\Models;

use App\Notifications\OrderUpdated;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUS = [
        'pending' => 'Menunggu persetujuan',
        'awaiting_payment' => 'Menunggu pembayaran',
        'in_progress' => 'Sedang dikerjakan',
        'review' => 'Menunggu review',
        'revision' => 'Revisi',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
        'refunded' => 'Dana dikembalikan',
    ];

    /** Status akhir: tidak ada aksi lagi. */
    public const CLOSED = ['completed', 'rejected', 'cancelled', 'refunded'];

    public const STEPS = ['Diajukan', 'Disetujui', 'Dikerjakan', 'Review', 'Selesai'];

    protected $fillable = [
        'code', 'client_id', 'artist_id', 'service_id', 'brief', 'price',
        'max_revisions', 'revisions_used', 'delivery_days', 'status',
        'paid_at', 'due_at', 'completed_at', 'refunded_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'due_at' => 'datetime',
        'completed_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $o) {
            if (! $o->code) {
                $o->code = 'ORR-' . strtoupper(Str::random(6));
            }
        });
    }

    public function client(): BelongsTo { return $this->belongsTo(User::class, 'client_id'); }
    public function artist(): BelongsTo { return $this->belongsTo(User::class, 'artist_id'); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
    public function files(): HasMany { return $this->hasMany(OrderFile::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
    public function review(): HasOne { return $this->hasOne(Review::class); }

    public function isClosed(): bool
    {
        return in_array($this->status, self::CLOSED, true);
    }

    /**
     * Dipanggil saat pembayaran terkonfirmasi (webhook / cek status). Aman dipanggil berulang.
     * Memakai lock supaya webhook dan "Cek status pembayaran" yang datang bersamaan tidak ganda.
     */
    public function markPaid(): void
    {
        $result = null;

        DB::transaction(function () use (&$result) {
            $o = self::lockForUpdate()->find($this->id);

            if ($o->status === 'awaiting_payment') {
                $o->update([
                    'status' => 'in_progress',
                    'paid_at' => now(),
                    'due_at' => now()->addDays($o->delivery_days ?: 7),
                ]);
                $result = 'paid';
            } elseif ($o->status === 'cancelled') {
                // Uang masuk setelah pesanan terlanjur dibatalkan -> dana dikembalikan (simulasi).
                $o->update(['status' => 'refunded', 'refunded_at' => now()]);
                $o->payments()->where('status', 'paid')->update(['status' => 'refunded']);
                $result = 'late';
            }
        });

        $this->refresh();

        if ($result === 'paid') {
            $this->artist->notify(new OrderUpdated($this, 'Pembayaran diterima', "Client sudah membayar {$this->code}. Silakan mulai mengerjakan (deadline {$this->due_at->format('d M Y')})."));
            $this->client->notify(new OrderUpdated($this, 'Pembayaran berhasil', "Pembayaran {$this->code} berhasil. Artist mulai mengerjakan."));
        } elseif ($result === 'late') {
            $this->client->notify(new OrderUpdated($this, 'Dana dikembalikan', "Pembayaran {$this->code} masuk setelah pesanan dibatalkan, sehingga dananya dikembalikan (simulasi)."));
        }
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    /** Index langkah pada progress bar (0..4). */
    public function stepIndex(): int
    {
        return match ($this->status) {
            'pending' => 0,
            'awaiting_payment' => 1,
            'in_progress', 'revision' => 2,
            'review' => 3,
            'completed' => 4,
            default => 0,
        };
    }

    /**
     * 2 varian tracker berdasarkan upload artist:
     * none  = belum ada hasil final, final = hasil final sudah diunggah.
     * (Sketsa / progres dikirim lewat chat, jadi tidak dilacak di sini.)
     */
    public function trackStage(): string
    {
        return $this->files->pluck('type')->contains('final') ? 'final' : 'none';
    }

    public function canRequestRevision(): bool
    {
        return $this->status === 'review' && $this->revisions_used < $this->max_revisions;
    }

    /** Waktu paling awal client boleh mengajukan refund (deadline + masa tenggang). */
    public function refundableAt(): ?\Illuminate\Support\Carbon
    {
        return $this->due_at?->copy()->addHours((int) config('orrika.refund_grace_hours', 0));
    }

    /** Refund hanya jika artist terlambat: sudah dibayar, belum ada hasil final, dan deadline terlewat. */
    public function canRequestRefund(): bool
    {
        return $this->status === 'in_progress'
            && $this->refundableAt() !== null
            && now()->gt($this->refundableAt());
    }

    public function isOverdue(): bool
    {
        return $this->status === 'in_progress' && $this->due_at !== null && now()->gt($this->due_at);
    }

    public function getPriceFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
