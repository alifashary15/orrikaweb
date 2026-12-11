<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h1 class="text-2xl font-extrabold">Portofolio saya</h1>
                <p class="text-sm text-gray-500">{{ $items->count() }} / {{ $max }} karya · tampil di halaman profil publikmu</p>
            </div>
            <a href="{{ route('artists.show', auth()->user()->username) }}" class="o-btn ghost">Lihat profil publik</a>
        </div>

        <form method="POST" action="{{ route('artist.portfolio.store') }}" enctype="multipart/form-data" class="o-card p-5 mb-6 grid md:grid-cols-[1fr_1fr_auto] gap-3 items-end">
            @csrf
            <div>
                <label class="font-semibold text-sm">Gambar karya</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required class="o-in mt-1">
                @error('image')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="font-semibold text-sm">Judul (opsional)</label>
                <input name="title" maxlength="120" value="{{ old('title') }}" class="o-in mt-1" placeholder="mis. Elf pemanah">
                @error('title')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <button class="o-btn" @disabled($items->count() >= $max)>+ Tambah</button>
        </form>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @forelse ($items as $it)
                <div>
                    <div class="o-gal" style="background-image:url('{{ $it->url }}')">
                        @if ($it->title)<span>{{ $it->title }}</span>@endif
                    </div>
                    <form method="POST" action="{{ route('artist.portfolio.destroy', $it) }}" onsubmit="return confirm('Hapus karya ini?')" class="mt-2">
                        @csrf @method('DELETE')<button class="o-btn danger w-full !py-1 !text-xs">Hapus</button>
                    </form>
                </div>
            @empty
                <div class="o-card p-10 text-center text-gray-500 col-span-full">Belum ada karya. Unggah karya terbaikmu supaya client yakin memesan.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>
