<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    /** Pilihan urutan di halaman jelajah. */
    public const SORTS = [
        'terbaru' => 'Terbaru',
        'termurah' => 'Harga termurah',
        'termahal' => 'Harga termahal',
        'rating' => 'Rating tertinggi',
    ];

    public function home()
    {
        $services = Service::with('artist')->withRating()->where('is_open', true)->latest()->take(8)->get();

        // angka nyata dari database untuk strip statistik di beranda
        $stats = [
            'artist' => User::where('role', 'artist')->count(),
            'layanan' => Service::where('is_open', true)->count(),
            'selesai' => Order::where('status', 'completed')->count(),
        ];

        return view('home', compact('services', 'stats'));
    }

    public function explore(Request $r)
    {
        $maxPrice = (int) $r->input('max_price', 1000000);
        $sort = array_key_exists((string) $r->input('sort'), self::SORTS) ? (string) $r->input('sort') : 'terbaru';
        $like = DB::getDriverName() === 'pgsql' ? 'ilike' : 'like'; // Postgres/Supabase: pencarian tidak peka huruf besar-kecil

        $query = Service::with('artist')
            ->withRating()
            ->where('is_open', true)
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('title', $like, "%{$s}%")
                ->orWhereHas('artist', fn ($a) => $a->where('name', $like, "%{$s}%"))))
            ->when($r->category, fn ($q, $c) => $q->whereIn('category', (array) $c))
            ->when($maxPrice < 1000000, fn ($q) => $q->where('price', '<=', $maxPrice));

        match ($sort) {
            'termurah' => $query->orderBy('price')->orderByDesc('id'),
            'termahal' => $query->orderByDesc('price')->orderByDesc('id'),
            // rata-rata rating lewat subquery (tanpa rating dianggap 0), portabel untuk Postgres/SQLite/MySQL
            'rating' => $query->orderByDesc(
                Review::query()->selectRaw('coalesce(avg(rating), 0)')->whereColumn('reviews.service_id', 'services.id')
            )->orderByDesc('id'),
            default => $query->latest()->orderByDesc('id'),
        };

        $services = $query->paginate(12)->withQueryString();
        $sorts = self::SORTS;

        return view('explore', compact('services', 'maxPrice', 'sort', 'sorts'));
    }

    public function service(Service $service)
    {
        $service->load('artist')->loadAvg('reviews', 'rating')->loadCount('reviews');
        $reviews = $service->reviews()->with('client:id,name')->latest()->take(10)->get();

        return view('services.show', compact('service', 'reviews'));
    }

    public function artist(User $user)
    {
        abort_unless($user->isArtist(), 404);

        $services = $user->services()->withRating()->where('is_open', true)->latest()->get();
        $portfolio = $user->portfolioItems()->latest()->get();
        $reviews = $user->reviewsReceived()->with(['client:id,name', 'service:id,title'])->latest()->take(10)->get();
        $ratingAvg = $user->reviewsReceived()->avg('rating');
        $ratingCount = $user->reviewsReceived()->count();
        // sebaran bintang (5..1) untuk grafik batang di profil
        $dist = $user->reviewsReceived()->selectRaw('rating, count(*) as n')->groupBy('rating')->pluck('n', 'rating');
        $selesai = $user->artistOrders()->where('status', 'completed')->count();

        return view('artists.show', [
            'artist' => $user,
            'services' => $services,
            'portfolio' => $portfolio,
            'reviews' => $reviews,
            'ratingAvg' => $ratingAvg,
            'ratingCount' => $ratingCount,
            'dist' => $dist,
            'selesai' => $selesai,
        ]);
    }
}
