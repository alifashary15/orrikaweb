<?php

namespace App\Http\Controllers\Artist;

use App\Http\Controllers\Controller;
use App\Models\PortfolioItem;
use App\Services\ImageStore;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $r)
    {
        $items = $r->user()->portfolioItems()->latest()->get();

        return view('artist.portfolio.index', [
            'items' => $items,
            'max' => (int) config('orrika.portfolio_max', 24),
        ]);
    }

    public function store(Request $r)
    {
        $max = (int) config('orrika.portfolio_max', 24);
        abort_if($r->user()->portfolioItems()->count() >= $max, 422, "Portofolio maksimal {$max} karya. Hapus salah satu dulu.");

        $data = $r->validate([
            'title' => ['nullable', 'string', 'max:120'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $up = app(ImageStore::class)->put($r->file('image'), "portfolio/{$r->user()->id}");

        $r->user()->portfolioItems()->create([
            'title' => $data['title'] ?? null,
            'image_path' => $up['url'],
            'image_public_id' => $up['public_id'],
        ]);

        return back()->with('ok', 'Karya ditambahkan ke portofolio.');
    }

    public function destroy(Request $r, PortfolioItem $portfolio)
    {
        abort_unless($portfolio->user_id === $r->user()->id, 403);

        app(ImageStore::class)->delete($portfolio->image_public_id);
        $portfolio->delete();

        return back()->with('ok', 'Karya dihapus.');
    }
}
