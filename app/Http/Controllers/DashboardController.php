<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $u = $request->user();
        $col = $u->isArtist() ? 'artist_id' : 'client_id';

        // Statistik dihitung di database (bukan memuat semua order ke memori).
        $by = Order::where($col, $u->id)
            ->selectRaw('status, count(*) as n, sum(price) as total')
            ->groupBy('status')->get()->keyBy('status');

        $count = fn (array $statuses) => collect($statuses)->sum(fn ($s) => (int) ($by->get($s)?->n ?? 0));

        $active = ['awaiting_payment', 'in_progress', 'review', 'revision'];

        $stats = $u->isArtist()
            ? [
                'Menunggu persetujuan' => $count(['pending']),
                'Sedang berjalan' => $count($active),
                'Selesai' => $count(['completed']),
                'Pendapatan' => 'Rp ' . number_format((int) ($by->get('completed')?->total ?? 0), 0, ',', '.'),
            ]
            : [
                'Total pesanan' => (int) $by->sum('n'),
                'Sedang berjalan' => $count(array_merge(['pending'], $active)),
                'Selesai' => $count(['completed']),
            ];

        $total = (int) $by->sum('n');

        // Dashboard hanya menampilkan 10 pesanan terbaru; selengkapnya di halaman "Semua pesanan".
        $orders = Order::with(['client', 'artist', 'service', 'files'])
            ->where($col, $u->id)->latest()->take(10)->get();

        return view('dashboard', compact('orders', 'stats', 'total'));
    }
}
