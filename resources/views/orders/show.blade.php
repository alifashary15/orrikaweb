<x-app-layout>
    @php
        $isArtist = auth()->id() === $order->artist_id;
        $isClient = auth()->id() === $order->client_id;
        $other = $isArtist ? $order->client : $order->artist;
        $closed = $order->isClosed();
    @endphp

    <div class="max-w-5xl mx-auto px-4 py-8">
        <div class="flex flex-wrap items-center gap-3 mb-6">
            <h1 class="text-2xl font-extrabold">{{ $order->code }}</h1>
            <span class="o-badge o-b-{{ $order->status }}">{{ $order->statusLabel() }}</span>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="md:col-span-2 space-y-6">
                <section class="o-card p-5">
                    <h2 class="font-extrabold mb-3">Tracking komisi</h2>
                    @include('partials.order-tracker', ['order' => $order])
                </section>

                <section class="o-card p-5">
                    <h2 class="font-extrabold mb-2">Brief</h2>
                    <p class="whitespace-pre-line text-sm">{{ $order->brief }}</p>
                </section>

                @if ($order->status === 'completed')
                    <section class="o-card p-5">
                        <h2 class="font-extrabold mb-2">Review</h2>
                        @if ($order->review)
                            @include('partials.review-item', ['review' => $order->review])
                        @elseif ($isClient)
                            <p class="text-sm text-gray-500 mb-3">Bagaimana hasil komisimu? Review membantu client lain memilih artist.</p>
                            <form method="POST" action="{{ route('orders.review', $order) }}" x-data="{ r: {{ (int) old('rating', 0) }}, h: 0 }" class="space-y-3">
                                @csrf
                                <input type="hidden" name="rating" :value="r">
                                <div class="flex gap-1 text-3xl leading-none" @mouseleave="h = 0">
                                    <template x-for="i in 5" :key="i">
                                        <button type="button" @click="r = i" @mouseenter="h = i" :class="(h || r) >= i ? 'o-star' : 'o-star-off'" :aria-label="i + ' bintang'">★</button>
                                    </template>
                                </div>
                                <textarea name="comment" rows="3" maxlength="1000" class="o-in" placeholder="Ceritakan pengalamanmu (opsional)">{{ old('comment') }}</textarea>
                                @foreach (['rating', 'comment'] as $k)
                                    @error($k)<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                                @endforeach
                                <button class="o-btn" :disabled="!r">Kirim review</button>
                            </form>
                        @else
                            <p class="text-sm text-gray-500">Client belum memberi review.</p>
                        @endif
                    </section>
                @endif

                <section class="o-card p-5">
                    <h2 class="font-extrabold mb-1">File</h2>
                    @forelse ($order->files->sortByDesc('id') as $f)
                        @include('partials.file-preview', ['f' => $f])
                    @empty
                        <p class="text-sm text-gray-500">Belum ada file.</p>
                    @endforelse
                </section>

                @if (! $closed && (($isArtist && in_array($order->status, ['in_progress', 'revision'])) || $isClient))
                    <section class="o-card p-5">
                        <h2 class="font-extrabold mb-3">{{ $isArtist ? 'Unggah hasil final' : 'Tambah referensi' }}</h2>
                        <form method="POST" action="{{ route('orders.files.store', $order) }}" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            @if ($isArtist)
                                <input type="hidden" name="type" value="final">
                                <p class="text-xs text-gray-500">Untuk update progres (sketsa, WIP), kirim gambar lewat chat. Upload di sini khusus hasil akhir dan akan dikirim ke client untuk direview.</p>
                            @else
                                <input type="hidden" name="type" value="reference">
                            @endif
                            <input type="file" name="file" required accept=".jpg,.jpeg,.png,.webp,.pdf" class="o-in">
                            <input name="note" class="o-in" placeholder="Catatan (opsional)" maxlength="500">
                            @foreach (['type', 'file', 'note'] as $k)
                                @error($k)<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                            @endforeach
                            <button class="o-btn">{{ $isArtist ? 'Kirim hasil untuk review' : 'Unggah' }}</button>
                        </form>
                    </section>
                @endif
            </div>

            <aside class="space-y-6">
                <section class="o-card p-5 text-sm space-y-1">
                    <p><b>Layanan:</b> {{ $order->service->title ?? '-' }}</p>
                    <p><b>Harga:</b> {{ $order->price_formatted }}</p>
                    <p><b>{{ $isArtist ? 'Client' : 'Artist' }}:</b> {{ $other->name }}</p>
                    <p><b>Revisi:</b> {{ $order->revisions_used }}/{{ $order->max_revisions }}</p>
                    <p><b>Dibuat:</b> {{ $order->created_at->format('d M Y') }}</p>
                    @if ($order->due_at)
                        <p><b>Deadline:</b> {{ $order->due_at->format('d M Y H:i') }}
                            @if ($order->isOverdue())<span class="text-[#8a2336] font-semibold">(terlambat)</span>@endif
                        </p>
                    @endif
                    @if ($order->refunded_at)
                        <p><b>Refund:</b> {{ $order->refunded_at->format('d M Y H:i') }}</p>
                    @endif
                    <button type="button" x-data class="o-btn ghost mt-3 w-full" @click="$dispatch('open-chat', { userId: {{ $other->id }} })"><x-icon name="message-circle" /> Chat {{ $other->name }}</button>
                </section>

                <section class="o-card p-5 space-y-3">
                    <h2 class="font-extrabold">Aksi</h2>
                    @if ($isArtist && $order->status === 'pending')
                        <form method="POST" action="{{ route('orders.transition', [$order, 'accept']) }}">@csrf<button class="o-btn w-full">Terima pesanan</button></form>
                        <form method="POST" action="{{ route('orders.transition', [$order, 'reject']) }}">@csrf<button class="o-btn danger w-full">Tolak</button></form>
                    @endif
                    @if ($isClient && $order->status === 'awaiting_payment')
                        <form method="POST" action="{{ route('orders.pay', $order) }}">@csrf<button class="o-btn alt w-full">Bayar dengan GoPay · {{ $order->price_formatted }}</button></form>
                        <a href="{{ route('payments.return', $order) }}" class="o-btn ghost w-full">Cek status pembayaran</a>
                        <p class="text-xs text-gray-500">Mode Sandbox: pembayaran uji, tidak memakai uang sungguhan.</p>
                    @endif
                    @if ($isClient && in_array($order->status, ['pending', 'awaiting_payment']))
                        <form method="POST" action="{{ route('orders.transition', [$order, 'cancel']) }}">@csrf<button class="o-btn danger w-full">Batalkan pesanan</button></form>
                    @endif
                    @if ($isClient && $order->status === 'review')
                        <form method="POST" action="{{ route('orders.transition', [$order, 'complete']) }}">@csrf<button class="o-btn w-full">Setujui & selesai</button></form>
                        @if ($order->canRequestRevision())
                            <form method="POST" action="{{ route('orders.transition', [$order, 'revision']) }}" class="space-y-2">@csrf
                                <textarea name="note" rows="2" class="o-in" placeholder="Apa yang perlu direvisi?"></textarea>
                                <button class="o-btn ghost w-full">Minta revisi</button>
                            </form>
                        @else
                            <p class="text-xs text-gray-500">Jatah revisi sudah habis.</p>
                        @endif
                    @endif
                    @if ($isClient && $order->canRequestRefund())
                        <p class="text-xs font-semibold text-[#8a2336]">Artist melewati deadline ({{ $order->due_at->format('d M Y H:i') }}).</p>
                        <form method="POST" action="{{ route('orders.transition', [$order, 'refund']) }}" onsubmit="return confirm('Ajukan refund untuk pesanan ini? Pesanan akan ditutup.')">
                            @csrf<button class="o-btn danger w-full">Ajukan refund</button>
                        </form>
                    @elseif ($isClient && $order->status === 'in_progress' && $order->refundableAt())
                        <p class="text-xs text-gray-500">Refund hanya bisa diajukan jika artist melewati deadline ({{ $order->refundableAt()->format('d M Y H:i') }}).</p>
                    @endif
                    @if ($isArtist && $order->isOverdue())
                        <p class="text-xs font-semibold text-[#8a2336]">Kamu sudah melewati deadline. Client bisa mengajukan refund kapan saja, unggah hasil final secepatnya.</p>
                    @endif
                    @if ($closed)<p class="text-sm text-gray-500">Tidak ada aksi lagi untuk pesanan ini.</p>@endif
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
