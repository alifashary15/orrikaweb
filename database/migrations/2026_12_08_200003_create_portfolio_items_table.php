<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete(); // artist
            $t->string('title', 120)->nullable();
            $t->string('image_path'); // URL Cloudinary
            $t->string('image_public_id')->nullable();
            $t->timestamps();
            $t->index('user_id');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('alter table "portfolio_items" enable row level security'); // Supabase
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_items');
    }
};
