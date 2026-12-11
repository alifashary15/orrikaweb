<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-8" x-data="{ max: {{ $maxPrice }}, price: {{ $maxPrice < 1000000 ? 'true' : 'false' }} }">
        <span class="o-eyebrow">Jelajah</span>
        <h1 class="o-h2" style="margin:.7rem 0 1.4rem">Temukan <span class="o-hl">karya impianmu.</span></h1>

        @php
            $filtered = request()->filled('q') || request()->filled('category') || $maxPrice < 1000000 || $sort !== 'terbaru';
            $icons = ['Half body' => 'user', 'Full body' => 'person-standing', 'Chibi' => 'ghost', 'Emote' => 'smile', 'Sampul' => 'image', 'Fanart' => 'heart', 'Lainnya' => 'sparkles'];
            $sortIcons = ['terbaru' => 'clock', 'termurah' => 'tag', 'termahal' => 'trending-up', 'rating' => 'star'];
        @endphp

        <form method="GET" class="o-fpanel">
            <span class="o-spark" style="right:22px;top:-20px" aria-hidden="true">✦</span>

            {{-- cari --}}
            <div class="o-fsearch">
                <div class="o-fsearch-in">
                    <span aria-hidden="true"><x-icon name="search" /></span>
                    <input name="q" value="{{ request('q') }}" class="o-in" placeholder="Cari judul layanan atau nama artist…" aria-label="Cari">
                </div>
                <button class="o-btn alt">Cari <span class="o-ic"><x-icon name="arrow-up-right" /></span></button>
            </div>

            {{-- gaya --}}
            <p class="o-flabel"><x-icon name="palette" /> Gaya</p>
            <div class="o-fchips">
                @foreach (\App\Models\Service::CATEGORIES as $c)
                    <label class="o-fchip">
                        <input type="checkbox" name="category[]" value="{{ $c }}" onchange="this.form.submit()" @checked(in_array($c, (array) request('category')))>
                        <span><x-icon :name="$icons[$c] ?? 'sparkles'" /> {{ $c }}</span>
                    </label>
                @endforeach
            </div>

            {{-- urutkan + harga --}}
            <p class="o-flabel"><x-icon name="arrow-up-down" /> Urutkan</p>
            <div class="o-fchips plain">
                @foreach ($sorts as $key => $label)
                    <label class="o-fchip">
                        <input type="radio" name="sort" value="{{ $key }}" onchange="this.form.submit()" @checked($sort === $key)>
                        <span><x-icon :name="$sortIcons[$key] ?? 'clock'" /> {{ $label }}</span>
                    </label>
                @endforeach
                <button type="button" class="o-fchip-btn" :class="price ? 'on' : ''" @click="price = !price"><x-icon name="sliders" /> Atur harga</button>
            </div>

            <div class="o-fprice" x-show="price" x-cloak x-transition>
                <div class="o-row" style="justify-content:space-between;margin-bottom:.8rem">
                    <b class="text-sm">Harga maksimal</b>
                    <span class="o-hl" style="font-size:.9rem;font-weight:800" x-text="max >= 1000000 ? 'Semua harga' : '≤ Rp ' + Number(max).toLocaleString('id-ID')"></span>
                </div>
                <input type="range" name="max_price" min="0" max="1000000" step="10000" x-model="max" :style="'--p:' + (max / 10000) + '%'" @change="$el.form.submit()" class="o-range" aria-label="Harga maksimal">
            </div>

            @if ($filtered)
                <div style="margin-top:1rem">
                    <a href="{{ route('explore') }}" class="o-btn ghost" style="padding:.3rem 1rem;font-size:.82rem">Reset filter <x-icon name="x" /></a>
                </div>
            @endif
        </form>

        <p class="o-count"><b>{{ $services->total() }}</b> layanan ditemukan <span style="color:var(--star)">✦</span></p>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse ($services as $service)
                @include('partials.service-card', ['service' => $service])
            @empty
                <p class="col-span-full text-center text-gray-500 py-12">Tidak ada layanan yang cocok. Coba kurangi filter ya.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $services->links() }}</div>
    </div>
</x-app-layout>
