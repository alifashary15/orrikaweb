<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\ImageStore;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /** Daftar percakapan + jumlah belum dibaca. */
    public function index(Request $r)
    {
        $u = $r->user();

        return Conversation::where('client_id', $u->id)->orWhere('artist_id', $u->id)
            ->with(['client:id,name', 'artist:id,name', 'latestMessage'])
            ->withCount(['messages as unread' => fn ($q) => $q->where('sender_id', '!=', $u->id)->whereNull('read_at')])
            ->get()
            ->sortByDesc(fn ($c) => optional($c->latestMessage)->created_at)
            ->values()
            ->map(fn ($c) => [
                'id' => $c->id,
                'with' => ($u->id === $c->client_id ? $c->artist : $c->client)->name,
                'last' => $c->latestMessage?->body ?: ($c->latestMessage?->image_url ? 'Gambar' : null),
                'unread' => $c->unread,
            ]);
    }

    /** Mulai / buka percakapan dengan user lain (client <-> artist). */
    public function start(Request $r, User $user)
    {
        $me = $r->user();
        abort_if($me->id === $user->id, 422, 'Tidak bisa chat dengan diri sendiri.');
        abort_unless($me->role !== $user->role, 422, 'Chat hanya antara client dan artist.');

        $c = Conversation::firstOrCreate([
            'client_id' => $me->isClient() ? $me->id : $user->id,
            'artist_id' => $me->isArtist() ? $me->id : $user->id,
        ]);

        return ['id' => $c->id];
    }

    public function messages(Request $r, Conversation $conversation)
    {
        $this->guard($conversation);
        $u = $r->user();

        $conversation->messages()->where('sender_id', '!=', $u->id)->whereNull('read_at')->update(['read_at' => now()]);

        return $conversation->messages()
            ->when($r->after, fn ($q, $a) => $q->where('id', '>', (int) $a))
            ->oldest('id')->get()
            ->map(fn ($m) => $this->format($m, $u->id));
    }

    public function send(Request $r, Conversation $conversation)
    {
        $this->guard($conversation);
        $data = $r->validate([
            'body' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'max:10240'],
        ]);
        abort_if(blank($data['body'] ?? null) && ! $r->hasFile('image'), 422, 'Pesan kosong.');

        $img = $r->hasFile('image') ? app(ImageStore::class)->put($r->file('image'), "chat/{$conversation->id}") : null;

        $m = $conversation->messages()->create([
            'sender_id' => $r->user()->id,
            'body' => $data['body'] ?? '',
            'image_url' => $img['url'] ?? null,
            'image_public_id' => $img['public_id'] ?? null,
        ]);
        $conversation->touch();

        return $this->format($m, $r->user()->id);
    }

    private function guard(Conversation $c): void
    {
        abort_unless(in_array(auth()->id(), [$c->client_id, $c->artist_id]), 403);
    }

    private function format(Message $m, int $uid): array
    {
        return ['id' => $m->id, 'mine' => $m->sender_id === $uid, 'body' => $m->body, 'image' => $m->image_url, 'time' => $m->created_at->format('H:i')];
    }
}
