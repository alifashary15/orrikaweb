<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained()->cascadeOnDelete(); // 1 review per pesanan
            $t->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('artist_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedTinyInteger('rating'); // 1..5
            $t->text('comment')->nullable();
            $t->timestamps();
            $t->index('artist_id');
            $t->index('service_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('alter table "reviews" enable row level security'); // Supabase
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
