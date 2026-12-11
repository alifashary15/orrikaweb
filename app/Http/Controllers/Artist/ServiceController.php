<?php

namespace App\Http\Controllers\Artist;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $r)
    {
        $services = $r->user()->services()->latest()->get();

        return view('artist.services.index', compact('services'));
    }

    public function create()
    {
        return view('artist.services.create');
    }

    public function store(Request $r)
    {
        $data = $this->validated($r);
        if ($r->hasFile('cover')) {
            $up = app(ImageStore::class)->put($r->file('cover'), 'covers');
            $data['cover_path'] = $up['url'];
            $data['cover_public_id'] = $up['public_id'];
        }

        $r->user()->services()->create($data);

        return redirect()->route('artist.services.index')->with('ok', 'Layanan dibuat.');
    }

    public function edit(Service $service)
    {
        $this->own($service);

        return view('artist.services.edit', compact('service'));
    }

    public function update(Request $r, Service $service)
    {
        $this->own($service);
        $data = $this->validated($r);

        if ($r->hasFile('cover')) {
            app(ImageStore::class)->delete($service->cover_public_id);
            $up = app(ImageStore::class)->put($r->file('cover'), 'covers');
            $data['cover_path'] = $up['url'];
            $data['cover_public_id'] = $up['public_id'];
        }

        $service->update($data);

        return redirect()->route('artist.services.index')->with('ok', 'Layanan diperbarui.');
    }

    public function destroy(Service $service)
    {
        $this->own($service);
        app(ImageStore::class)->delete($service->cover_public_id);
        $service->delete();

        return back()->with('ok', 'Layanan dihapus.');
    }

    private function own(Service $service): void
    {
        abort_unless($service->user_id === auth()->id(), 403);
    }

    private function validated(Request $r): array
    {
        $d = $r->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(Service::CATEGORIES)],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:10000', 'max:50000000'],
            'delivery_days' => ['required', 'integer', 'min:1', 'max:90'],
            'max_revisions' => ['required', 'integer', 'min:0', 'max:10'],
            'cover' => ['nullable', 'image', 'max:4096'],
        ]);
        unset($d['cover']);
        $d['is_open'] = $r->boolean('is_open');

        return $d;
    }
}
