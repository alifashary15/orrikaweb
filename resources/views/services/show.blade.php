<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-8 grid md:grid-cols-2 gap-8">
        <div class="o-card overflow-hidden">
            <div class="aspect-[4/5] {{ $service->cover_url ? '' : $service->gradient }}"
                 @if ($service->cover_url) style="background:url('{{ $service->cover_url }}') center/cover" @endif></div>
        </div>

        <div>
            <span class="o-pill">{{ $service->category }}</span>
            <h1 class="text-3xl font-extrabold mt-3">{{ $service->title }}</h1>
            <p class="mt-1 text-sm">oleh <a class="underline font-semibold" href="{{ route('artists.show', $service->artist->username) }}">{{ $service->artist->name }}</a></p>
            @if ($service->reviews_count > 0)
                <p class="mt-2 text-sm">@include('partials.stars', ['value' => $service->reviews_avg_rating]) <b>{{ number_format($service->reviews_avg_rating, 1) }}</b> <span class="text-gray-500">({{ $service->reviews_count }} review)</span></p>
            @endif
            <p class="text-3xl font-extrabold mt-4">{{ $service->price_formatted }}</p>
            <p class="text-sm text-gray-500">±{{ $service->delivery_days }} hari · {{ $service->max_revisions }}× revisi</p>
            <p class="mt-4 whitespace-pre-line">{{ $service->description }}</p>

            <div class="mt-6 flex flex-wrap gap-3">
                @guest
                    <a href="{{ route('login') }}" class="o-btn">Masuk untuk memesan</a>
                @else
                    @if (auth()->user()->isClient())
                        <a href="{{ route('orders.create', $service) }}" class="o-btn">Pesan komisi</a>
                        <button type="button" x-data class="o-btn ghost" @click="$dispatch('open-chat', { userId: {{ $service->user_id }} })"><x-icon name="message-circle" /> Chat artist</button>
                    @elseif (auth()->id() === $service->user_id)
                        <a href="{{ route('artist.services.edit', $service) }}" class="o-btn ghost">Edit layanan</a>
                    @else
                        <p class="text-sm text-gray-500">Masuk sebagai client untuk memesan komisi.</p>
                    @endif
                @endguest
            </div>
            @unless ($service->is_open)<p class="mt-3 text-sm text-[#8a2336] font-semibold">Layanan ini sedang ditutup.</p>@endunless
        </div>

        <section class="md:col-span-2 o-card p-5">
            <h2 class="font-extrabold mb-2">Review client ({{ $service->reviews_count }})</h2>
            @forelse ($reviews as $review)
                @include('partials.review-item', ['review' => $review])
            @empty
                <p class="text-sm text-gray-500">Belum ada review untuk layanan ini.</p>
            @endforelse
        </section>
    </div>
</x-app-layout>
