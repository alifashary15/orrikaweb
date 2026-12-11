<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Midtrans
{
    private function key(): string
    {
        return (string) config('orrika.midtrans.server_key');
    }

    private function prod(): bool
    {
        return (bool) config('orrika.midtrans.is_production');
    }

    /** @return array{token: string, redirect_url: string} */
    public function createSnap(Order $order, string $midtransOrderId, string $finishUrl): array
    {
        $base = $this->prod() ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';

        $res = Http::withBasicAuth($this->key(), '')->acceptJson()->asJson()
            ->post($base . '/snap/v1/transactions', [
                'transaction_details' => ['order_id' => $midtransOrderId, 'gross_amount' => $order->price],
                'enabled_payments' => ['gopay'],
                'item_details' => [[
                    'id' => 'svc-' . ($order->service_id ?? 0),
                    'price' => $order->price,
                    'quantity' => 1,
                    'name' => Str::limit($order->service->title ?? 'Komisi ilustrasi', 50, ''),
                ]],
                'customer_details' => ['first_name' => $order->client->name, 'email' => $order->client->email],
                'callbacks' => ['finish' => $finishUrl],
                'expiry' => ['unit' => 'minutes', 'duration' => (int) config('orrika.payment_expiry_minutes', 60)],
            ]);

        if (! $res->successful()) {
            // Detail error Midtrans cukup masuk log; jangan ditampilkan ke user.
            Log::error('Midtrans createSnap gagal', ['status' => $res->status(), 'body' => $res->body()]);
            abort(502, 'Gagal membuat pembayaran. Silakan coba lagi sebentar lagi.');
        }

        return ['token' => $res['token'], 'redirect_url' => $res['redirect_url']];
    }

    public function status(string $midtransOrderId): array
    {
        $base = $this->prod() ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';

        return Http::withBasicAuth($this->key(), '')->acceptJson()
            ->get("{$base}/v2/{$midtransOrderId}/status")->json() ?? [];
    }

    public function validSignature(array $p): bool
    {
        $expected = hash('sha512', ($p['order_id'] ?? '') . ($p['status_code'] ?? '') . ($p['gross_amount'] ?? '') . $this->key());

        return hash_equals($expected, (string) ($p['signature_key'] ?? ''));
    }
}
