<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->unsignedTinyInteger('delivery_days')->default(7)->after('max_revisions');
            $t->timestamp('due_at')->nullable()->after('paid_at');
            $t->timestamp('refunded_at')->nullable()->after('completed_at');
        });

        // Isi data lama: salin estimasi hari dari layanan, lalu hitung deadline
        // untuk pesanan yang sudah dibayar dan masih dikerjakan.
        foreach (DB::table('orders')->get() as $o) {
            $days = $o->service_id
                ? (int) (DB::table('services')->where('id', $o->service_id)->value('delivery_days') ?: 7)
                : 7;

            $upd = ['delivery_days' => $days];

            if (in_array($o->status, ['in_progress', 'revision'], true)) {
                $base = $o->paid_at ?: $o->updated_at ?: now();
                $upd['due_at'] = \Illuminate\Support\Carbon::parse($base)->addDays($days);
            }

            DB::table('orders')->where('id', $o->id)->update($upd);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->dropColumn(['delivery_days', 'due_at', 'refunded_at']);
        });
    }
};
