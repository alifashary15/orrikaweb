<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use App\Notifications\OrderUpdated;
use App\Services\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $r)
    {
        $u = $r->user();
        $orders = Order::with(['client', 'artist', 'service', 'files'])
            ->where($u->isArtist() ? 'artist_id' : 'client_id', $u->id)
            ->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create(Service $service)
    {
        abort_unless(auth()->user()->isClient(), 403, 'Hanya akun client yang bisa memesan komisi.');
        abort_unless($service->is_open, 404);

        return view('orders.create', compact('service'));
    }

    public function store(Request $r, Service $service)
    {
        abort_unless($r->user()->isClient(), 403);
        abort_unless($service->is_open, 404);

        $data = $r->validate([
            'brief' => ['required', 'string', 'min:20', 'max:3000'],
            'reference' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ]);

        $order = DB::transaction(function () use ($r, $service, $data) {
            $order = Order::create([
                'client_id' => $r->user()->id,
                'artist_id' => $service->user_id,
                'service_id' => $service->id,
                'brief' => $data['brief'],
                'price' => $service->price,
                'max_revisions' => $service->max_revisions,
                'delivery_days' => $service->delivery_days, // disalin supaya deadline tidak ikut berubah kalau layanan diedit
            ]);

            if ($r->hasFile('reference')) {
                $f = $r->file('reference');
                $up = app(ImageStore::class)->put($f, "orders/{$order->id}");
                $order->files()->create([
                    'user_id' => $r->user()->id,
                    'type' => 'reference',
                    'path' => $up['url'],
                    'public_id' => $up['public_id'],
                    'original_name' => $f->getClientOriginalName(),
                ]);
            }

            return $order;
        });

        $service->artist->notify(new OrderUpdated(
            $order, 'Pesanan komisi baru',
            "Pesanan {$order->code} dari {$r->user()->name} menunggu persetujuanmu."
        ));

        return redirect()->route('orders.show', $order)->with('ok', 'Pesanan terkirim. Menunggu persetujuan artist.');
    }

    public function show(Order $order)
    {
        abort_unless(in_array(auth()->id(), [$order->client_id, $order->artist_id]), 403);
        $order->load(['client', 'artist', 'service', 'files.user', 'review']);

        return view('orders.show', compact('order'));
    }

    /** accept | reject | cancel | revision | complete | refund  (pembayaran: PaymentController) */
    public function transition(Request $r, Order $order, string $action)
    {
        $uid = $r->user()->id;
        abort_unless($uid === $order->client_id || $uid === $order->artist_id, 403);

        // Validasi input sebelum membuka transaksi.
        $note = null;
        if ($action === 'revision') {
            $note = $r->validate(['note' => ['nullable', 'string', 'max:500']])['note'] ?? null;
        }

        // Kunci baris pesanan: klik ganda / dua request bersamaan tidak bisa lolos dua kali
        // (mis. menghabiskan jatah revisi dua kali).
        DB::transaction(function () use ($order, $uid, $action, $note) {
            $order = Order::lockForUpdate()->findOrFail($order->id);

            $isArtist = $uid === $order->artist_id;
            $isClient = $uid === $order->client_id;
            $s = $order->status;

            switch ($action) {
                case 'accept':
                    abort_unless($isArtist && $s === 'pending', 403);
                    $order->update(['status' => 'awaiting_payment']);
                    $this->tell($order->client, $order, 'Komisi disetujui', "Artist menyetujui {$order->code}. Silakan lakukan pembayaran.");
                    break;

                case 'reject':
                    abort_unless($isArtist && $s === 'pending', 403);
                    $order->update(['status' => 'rejected']);
                    $this->tell($order->client, $order, 'Komisi ditolak', "Artist menolak pesanan {$order->code}.");
                    break;

                case 'cancel':
                    abort_unless($isClient && in_array($s, ['pending', 'awaiting_payment']), 403);
                    $order->update(['status' => 'cancelled']);
                    $this->tell($order->artist, $order, 'Pesanan dibatalkan', "Client membatalkan {$order->code}.");
                    break;

                case 'revision':
                    abort_unless($isClient && $order->canRequestRevision(), 403);
                    $order->update(['status' => 'revision', 'revisions_used' => $order->revisions_used + 1]);
                    $this->tell($order->artist, $order, 'Permintaan revisi', "Client meminta revisi untuk {$order->code}." . ($note ? " Catatan: {$note}" : ''));
                    break;

                case 'complete':
                    abort_unless($isClient && $s === 'review', 403);
                    $order->update(['status' => 'completed', 'completed_at' => now()]);
                    $this->tell($order->artist, $order, 'Komisi selesai', "Client menyetujui hasil {$order->code}. Selamat!");
                    break;

                case 'refund':
                    // Refund (simulasi) hanya jika artist terlambat melewati deadline.
                    abort_unless($isClient, 403);
                    abort_unless($order->canRequestRefund(), 403, 'Refund hanya bisa diajukan setelah artist melewati deadline.');
                    $order->update(['status' => 'refunded', 'refunded_at' => now()]);
                    $order->payments()->where('status', 'paid')->update(['status' => 'refunded']);
                    $this->tell($order->artist, $order, 'Pesanan direfund', "Pesanan {$order->code} direfund karena melewati deadline.");
                    break;

                default:
                    abort(404);
            }
        });

        return back()->with('ok', $action === 'refund'
            ? 'Refund diproses. Dana dikembalikan (simulasi sandbox).'
            : 'Status pesanan diperbarui.');
    }

    private function tell($user, Order $order, string $title, string $msg): void
    {
        $user->notify(new OrderUpdated($order, $title, $msg));
    }
}
