<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete(); // artist
            $t->string('title');
            $t->string('category')->default('Lainnya');
            $t->text('description');
            $t->unsignedInteger('price');
            $t->unsignedTinyInteger('delivery_days')->default(7);
            $t->unsignedTinyInteger('max_revisions')->default(2);
            $t->boolean('is_open')->default(true);
            $t->string('cover_path')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
