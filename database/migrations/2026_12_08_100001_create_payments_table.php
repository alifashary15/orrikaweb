<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->string('midtrans_order_id')->unique();
            $t->unsignedInteger('amount');
            $t->string('status', 12)->default('pending'); // pending | paid | failed
            $t->string('snap_token')->nullable();
            $t->text('redirect_url')->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('alter table "payments" enable row level security'); // Supabase
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
