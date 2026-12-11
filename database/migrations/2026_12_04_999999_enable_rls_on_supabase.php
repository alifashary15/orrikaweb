<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Khusus Supabase (Postgres): tabel di schema "public" otomatis terekspos lewat REST API (anon key).
 * Aktifkan Row Level Security tanpa policy -> API publik tidak bisa baca/tulis apa pun,
 * sedangkan Laravel (role postgres, BYPASSRLS) tetap normal.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        foreach (DB::select("select tablename from pg_tables where schemaname = 'public'") as $t) {
            DB::statement('alter table "' . $t->tablename . '" enable row level security');
        }
    }

    public function down(): void
    {
        // dibiarkan kosong: RLS sebaiknya tetap aktif
    }
};
