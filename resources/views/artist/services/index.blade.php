<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-extrabold">Layanan saya</h1>
            <a href="{{ route('artist.services.create') }}" class="o-btn">+ Buat layanan</a>
        </div>

        <div class="space-y-3">
            @forelse ($services as $s)
                <div class="o-card p-4 flex flex-wrap items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl border border-black {{ $s->cover_url ? '' : $s->gradient }}"
                         @if ($s->cover_url) style="background:url('{{ $s->cover_url }}') center/cover" @endif></div>
                    <div class="flex-1 min-w-[180px]">
                        <b>{{ $s->title }}</b>
                        <p class="text-sm text-gray-500">{{ $s->category }} · {{ $s->price_formatted }} · ±{{ $s->delivery_days }} hari · {{ $s->max_revisions }}× revisi</p>
                    </div>
                    <span class="o-badge {{ $s->is_open ? 'o-b-completed' : 'o-b-rejected' }}">{{ $s->is_open ? 'Dibuka' : 'Ditutup' }}</span>
                    <a href="{{ route('artist.services.edit', $s) }}" class="o-btn ghost">Edit</a>
                    <form method="POST" action="{{ route('artist.services.destroy', $s) }}" onsubmit="return confirm('Hapus layanan ini?')">
                        @csrf @method('DELETE')<button class="o-btn danger">Hapus</button>
                    </form>
                </div>
            @empty
                <div class="o-card p-10 text-center text-gray-500">Belum ada layanan. <a class="underline font-semibold" href="{{ route('artist.services.create') }}">Buat yang pertama</a>.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>
