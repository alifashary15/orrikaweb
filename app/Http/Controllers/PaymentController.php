<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\Midtrans;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /** Client klik "Bayar" -> buat transaksi Snap -> redirect ke halaman bayar Midtrans (GoPay). */
    public function start(Request $r, Order $order, Midtrans $midtrans)
    {
        abort_unless($r->user()->id === $order->client_id, 403);

        // Dikunci supaya klik ganda tidak membuat dua transaksi Snap.
        $payment = DB::transaction(function () use ($order, $midtrans) {
            $order = Order::lockForUpdate()->findOrFail($order->id);
            abort_unless($order->status === 'awaiting_payment', 403);

            // Pakai ulang link pembayaran yang masih berlaku; yang sudah lewat masa berlaku ditutup.
            $limit = max(1, (int) config('orrika.payment_expiry_minutes', 60) - 5);
            $existing = $order->payments()->where('status', 'pending')->latest()->first();

            if ($existing && $existing->created_at->gt(now()->subMinutes($limit))) {
                return $existing;
            }

            $order->payments()->where('status', 'pending')->update(['status' => 'failed']);

            $mid = $order->code . '-' . time();
            $snap = $midtrans->createSnap($order->load(['service', 'client']), $mid, route('payments.return', $order));

            return $order->payments()->create([
                'midtrans_order_id' => $mid,
                'amount' => $order->price,
                'snap_token' => $snap['token'],
                'redirect_url' => $snap['redirect_url'],
            ]);
        });

        return redirect()->away($payment->redirect_url);
    }

    /** Dipanggil saat client kembali dari Midtrans (dan tombol "Cek status pembayaran"). */
    public function return(Request $r, Order $order, Midtrans $midtrans)
    {
        abort_unless($r->user()->id === $order->client_id, 403);

        $payment = $order->payments()->latest()->first();

        if ($payment) {
            $payment->applyStatus($midtrans->status($payment->midtrans_order_id));
            $payment->refresh();
        }

        $msg = match ($payment?->status) {
            'paid' => 'Pembayaran berhasil! Artist akan mulai mengerjakan.',
            'failed' => 'Pembayaran gagal atau kedaluwarsa. Silakan coba bayar lagi.',
            'refunded' => 'Pembayaran ini sudah dikembalikan.',
            default => 'Pembayaran belum terkonfirmasi. Selesaikan pembayaran lalu klik "Cek status pembayaran".',
        };

        return redirect()->route('orders.show', $order)->with('ok', $msg);
    }

    /** Notifikasi dari Midtrans (butuh URL publik, mis. ngrok). */
    public function webhook(Request $r, Midtrans $midtrans)
    {
        $p = $r->all();
        abort_unless($midtrans->validSignature($p), 403);

        $payment = Payment::where('midtrans_order_id', $p['order_id'] ?? '')->first();
        $payment?->applyStatus($p); // nominal juga dicocokkan di dalam applyStatus()

        return response()->json(['ok' => true]);
    }
}
