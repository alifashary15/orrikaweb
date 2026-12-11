<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pw = Hash::make('password');

        $kyle = User::create(['name' => 'Kyle', 'username' => 'kyleinart', 'email' => 'artist@orrika.test', 'password' => $pw, 'role' => 'artist', 'bio' => 'Ilustrator karakter & fanart. Open komisi bulan ini!']);
        $mira = User::create(['name' => 'Mira', 'username' => 'mirasketch', 'email' => 'mira@orrika.test', 'password' => $pw, 'role' => 'artist', 'bio' => 'Chibi, emote, dan sketsa fantasi.']);
        $client = User::create(['name' => 'Aulia', 'username' => 'aulia', 'email' => 'client@orrika.test', 'password' => $pw, 'role' => 'client']);

        $half = $kyle->services()->create(['title' => 'Half body illustration', 'category' => 'Half body', 'description' => '1 ilustrasi karakter, background sederhana, 2 kali revisi.', 'price' => 350000, 'delivery_days' => 5, 'max_revisions' => 2]);
        $kyle->services()->create(['title' => 'Full body illustration', 'category' => 'Full body', 'description' => 'Karakter full body, background sederhana, PNG tanpa background.', 'price' => 600000, 'delivery_days' => 7, 'max_revisions' => 2]);
        $mira->services()->create(['title' => 'Chibi ekspresi (3 pose)', 'category' => 'Chibi', 'description' => 'Set chibi dengan 3 ekspresi.', 'price' => 150000, 'delivery_days' => 4, 'max_revisions' => 1]);
        $mira->services()->create(['title' => 'Paket emote streamer', 'category' => 'Emote', 'description' => '5 emote siap upload.', 'price' => 280000, 'delivery_days' => 6, 'max_revisions' => 2]);

        Order::create(['client_id' => $client->id, 'artist_id' => $kyle->id, 'service_id' => $half->id, 'brief' => 'Karakter elf pemanah rambut perak, mata hijau, armor ringan warna teal.', 'price' => $half->price, 'max_revisions' => $half->max_revisions]);
    }
}
