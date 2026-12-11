<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', fn (Blueprint $t) => $t->string('cover_public_id')->nullable());
        Schema::table('order_files', fn (Blueprint $t) => $t->string('public_id')->nullable());
    }

    public function down(): void
    {
        Schema::table('services', fn (Blueprint $t) => $t->dropColumn('cover_public_id'));
        Schema::table('order_files', fn (Blueprint $t) => $t->dropColumn('public_id'));
    }
};
