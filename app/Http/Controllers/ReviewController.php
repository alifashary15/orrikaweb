<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Notifications\OrderUpdated;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** Client memberi rating + komentar setelah pesanan selesai (1 review per pesanan). */
    public function store(Request $r, Order $order)
    {
        abort_unless($r->user()->id === $order->client_id, 403);
        abort_unless($order->status === 'completed', 403, 'Review hanya bisa diberikan setelah pesanan selesai.');
        abort_if($order->review()->exists(), 403, 'Kamu sudah memberi review untuk pesanan ini.');

        $data = $r->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            Review::create([
                'order_id' => $order->id,
                'client_id' => $order->client_id,
                'artist_id' => $order->artist_id,
                'service_id' => $order->service_id,
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
            ]);
        } catch (UniqueConstraintViolationException $e) {
            return back()->with('ok', 'Review untuk pesanan ini sudah ada.'); // klik ganda
        }

        $order->artist->notify(new OrderUpdated(
            $order, 'Review baru', "{$r->user()->name} memberi {$data['rating']}★ untuk {$order->code}."
        ));

        return back()->with('ok', 'Terima kasih! Review terkirim.');
    }
}
