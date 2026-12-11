<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('artist_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $t->text('brief');
            $t->unsignedInteger('price');
            $t->unsignedTinyInteger('max_revisions')->default(2);
            $t->unsignedTinyInteger('revisions_used')->default(0);
            // pending | awaiting_payment | in_progress | review | revision | completed | rejected | cancelled
            $t->string('status', 20)->default('pending');
            $t->timestamp('paid_at')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('order_files', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete(); // uploader
            $t->string('type', 12); // reference | sketch | final
            $t->string('path');
            $t->string('original_name')->nullable();
            $t->string('note', 500)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_files');
        Schema::dropIfExists('orders');
    }
};
