<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Notifications\OrderUpdated;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireOrders extends Command
{
    protected $signature = 'orders:expire';

    protected $description = 'Batalkan pesanan yang menggantung dan selesaikan otomatis pesanan yang tidak direview client';

    public function handle(): int
    {
        $pendingDays = (int) config('orrika.pending_expire_days', 3);
        $payDays = (int) config('orrika.awaiting_payment_expire_days', 2);
        $reviewDays = (int) config('orrika.review_auto_complete_days', 7);

        // 1) pending: artist tidak merespons
        $a = $this->process('pending', 'created_at', $pendingDays, ['status' => 'cancelled'], function (Order $o) use ($pendingDays) {
            $o->client->notify(new OrderUpdated($o, 'Pesanan kedaluwarsa', "{$o->code} dibatalkan otomatis karena artist tidak merespons dalam {$pendingDays} hari."));
            $o->artist->notify(new OrderUpdated($o, 'Pesanan kedaluwarsa', "{$o->code} dibatalkan otomatis karena tidak direspons dalam {$pendingDays} hari."));
        });

        // 2) awaiting_payment: client tidak membayar
        // (payment 'pending' sengaja dibiarkan: kalau dibayar terlambat, Order::markPaid() akan merefund-nya)
        $b = $this->process('awaiting_payment', 'updated_at', $payDays, ['status' => 'cancelled'], function (Order $o) use ($payDays) {
            $o->client->notify(new OrderUpdated($o, 'Pesanan dibatalkan', "{$o->code} dibatalkan otomatis karena belum dibayar dalam {$payDays} hari."));
            $o->artist->notify(new OrderUpdated($o, 'Pesanan dibatalkan', "{$o->code} dibatalkan otomatis karena client tidak membayar."));
        });

        // 3) review: client tidak merespons hasil final
        $c = $this->process('review', 'updated_at', $reviewDays, ['status' => 'completed', 'completed_at' => now()], function (Order $o) use ($reviewDays) {
            $o->client->notify(new OrderUpdated($o, 'Pesanan selesai otomatis', "{$o->code} otomatis diselesaikan karena tidak ada respons dalam {$reviewDays} hari."));
            $o->artist->notify(new OrderUpdated($o, 'Pesanan selesai otomatis', "{$o->code} otomatis selesai karena client tidak merespons {$reviewDays} hari. Selamat!"));
        });

        $this->info("pending dibatalkan: {$a} | belum bayar dibatalkan: {$b} | review diselesaikan: {$c}");

        return self::SUCCESS;
    }

    /**
     * @param  string  $status  status asal
     * @param  string  $column  kolom waktu yang dipakai sebagai patokan
     * @param  array   $update  perubahan yang diterapkan
     */
    private function process(string $status, string $column, int $days, array $update, callable $notify): int
    {
        $n = 0;

        Order::where('status', $status)
            ->where($column, '<', now()->subDays($days))
            ->with(['client', 'artist'])
            ->chunkById(100, function ($orders) use ($status, $update, $notify, &$n) {
                foreach ($orders as $order) {
                    $done = DB::transaction(function () use ($order, $status, $update) {
                        $o = Order::lockForUpdate()->find($order->id);

                        // status bisa saja berubah sejak query tadi (mis. client baru saja membayar)
                        if (! $o || $o->status !== $status) {
                            return false;
                        }

                        $o->update($update);

                        return true;
                    });

                    if ($done) {
                        $notify($order->fresh(['client', 'artist']));
                        $n++;
                    }
                }
            });

        return $n;
    }
}
