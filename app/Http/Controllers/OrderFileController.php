<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Notifications\OrderUpdated;
use App\Services\ImageStore;
use Illuminate\Http\Request;

class OrderFileController extends Controller
{
    public function store(Request $r, Order $order)
    {
        $u = $r->user();
        abort_unless(in_array($u->id, [$order->client_id, $order->artist_id]), 403);
        $isArtist = $u->id === $order->artist_id;

        // Artist hanya mengunggah hasil final (progres/sketsa lewat chat); client hanya referensi.
        $data = $r->validate([
            'type' => ['required', $isArtist ? 'in:final' : 'in:reference'],
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($isArtist) {
            abort_unless(in_array($order->status, ['in_progress', 'revision']), 403, 'Upload hanya bisa saat komisi sedang dikerjakan.');
        } else {
            abort_if($order->isClosed(), 403);
        }

        $f = $r->file('file');
        $up = app(ImageStore::class)->put($f, "orders/{$order->id}");
        $order->files()->create([
            'user_id' => $u->id,
            'type' => $data['type'],
            'path' => $up['url'],
            'public_id' => $up['public_id'],
            'original_name' => $f->getClientOriginalName(),
            'note' => $data['note'] ?? null,
        ]);

        if ($isArtist) {
            $order->update(['status' => 'review']);
            $order->client->notify(new OrderUpdated($order, 'Hasil final diunggah', "Hasil {$order->code} siap direview."));
        } else {
            $order->artist->notify(new OrderUpdated($order, 'Referensi baru', "Client menambahkan referensi di {$order->code}."));
        }

        return back()->with('ok', 'File berhasil diunggah.');
    }
}
