<a href="{{ route('services.show', $service) }}" class="o-card block overflow-hidden transition hover:-translate-y-1">
    <div class="relative aspect-[4/3] {{ $service->cover_url ? '' : $service->gradient }}"
         style="border-bottom:2px solid var(--line);@if ($service->cover_url)background:url('{{ $service->cover_url }}') center/cover @endif">
        <span class="o-pill absolute left-3 top-3">{{ $service->category }}</span>
        <span class="o-pill absolute left-3 bottom-3 !font-bold">mulai {{ $service->price_formatted }}</span>
    </div>
    <div class="p-4">
        <h3 class="font-bold leading-snug">{{ $service->title }}</h3>
        <p class="text-sm text-gray-500 mt-1">oleh {{ $service->artist->name }} · ±{{ $service->delivery_days }} hari</p>
        @if (($service->reviews_count ?? 0) > 0)
            <p class="text-xs mt-1">@include('partials.stars', ['value' => $service->reviews_avg_rating]) <b>{{ number_format($service->reviews_avg_rating, 1) }}</b> <span class="text-gray-500">({{ $service->reviews_count }})</span></p>
        @endif
    </div>
</a>
