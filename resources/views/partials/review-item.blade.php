<div class="py-3 o-sep">
    <div class="flex flex-wrap items-center gap-2 text-sm">
        @include('partials.stars', ['value' => $review->rating])
        <b>{{ $review->client->name ?? 'Client' }}</b>
        <span class="text-xs text-gray-500">{{ $review->created_at->locale('id')->diffForHumans() }}@isset($showService) @if ($review->service) · {{ $review->service->title }} @endif @endisset</span>
    </div>
    @if ($review->comment)<p class="text-sm mt-1 whitespace-pre-line">{{ $review->comment }}</p>@endif
</div>
