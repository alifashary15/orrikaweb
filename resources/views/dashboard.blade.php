<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-extrabold">Halo, {{ auth()->user()->name }}</h1>
                <p class="text-gray-500">Dashboard {{ auth()->user()->isArtist() ? 'artist' : 'client' }}</p>
            </div>
            @if (auth()->user()->isArtist())
                <a href="{{ route('artist.services.create') }}" class="o-btn">+ Buat layanan</a>
            @else
                <a href="{{ route('explore') }}" class="o-btn">Cari artist</a>
            @endif
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            @foreach ($stats as $label => $value)
                <div class="o-card p-4"><p class="text-xs text-gray-500">{{ $label }}</p><p class="text-2xl font-extrabold mt-1">{{ $value }}</p></div>
            @endforeach
        </div>

        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xl font-extrabold">{{ auth()->user()->isArtist() ? 'Pesanan masuk' : 'Pesanan saya' }}</h2>
            @if ($total > $orders->count())
                <a href="{{ route('orders.index') }}" class="text-sm font-semibold underline">Lihat semua ({{ $total }})</a>
            @endif
        </div>
        <div class="space-y-4">
            @forelse ($orders as $order)
                @include('partials.order-row', ['order' => $order])
            @empty
                <div class="o-card p-10 text-center text-gray-500">
                    Belum ada pesanan.
                    @if (auth()->user()->isArtist())
                        <a class="underline font-semibold" href="{{ route('artist.services.create') }}">Buat layanan pertamamu</a>.
                    @else
                        <a class="underline font-semibold" href="{{ route('explore') }}">Jelajahi layanan</a>.
                    @endif
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
