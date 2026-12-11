<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;

class Payment extends Model
{
    // status: pending | paid | failed | refunded
    protected $fillable = ['order_id', 'midtrans_order_id', 'amount', 'status', 'snap_token', 'redirect_url', 'paid_at'];

    protected $casts = ['paid_at' => 'datetime'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** Terapkan status dari Midtrans (webhook atau pengecekan status). Aman dipanggil berulang. */
    public function applyStatus(array $d): void
    {
        // Tolak data yang nominalnya tidak sama dengan tagihan kita.
        if (isset($d['gross_amount']) && (int) round((float) $d['gross_amount']) !== (int) $this->amount) {
            Log::warning('Midtrans: nominal tidak cocok', ['payment' => $this->id, 'got' => $d['gross_amount'], 'expected' => $this->amount]);

            return;
        }

        $ts = $d['transaction_status'] ?? null;
        $fraud = $d['fraud_status'] ?? null;

        $paid = $ts === 'settlement' || ($ts === 'capture' && $fraud !== 'challenge');

        if ($paid && in_array($this->status, ['pending', 'failed'], true)) {
            $this->update(['status' => 'paid', 'paid_at' => now()]);
            $this->order->markPaid();
        } elseif (in_array($ts, ['expire', 'cancel', 'deny', 'failure'], true) && $this->status === 'pending') {
            $this->update(['status' => 'failed']);
        }
    }
}
