@php($other = auth()->id() === $order->artist_id ? $order->client : $order->artist)
<div class="o-card p-5">
    <div class="flex flex-wrap items-start justify-between gap-2 mb-4">
        <div>
            <a href="{{ route('orders.show', $order) }}" class="font-bold text-lg hover:underline">{{ $order->service->title ?? 'Layanan dihapus' }}</a>
            <p class="text-sm text-gray-500">{{ $order->code }} · {{ auth()->id() === $order->artist_id ? 'Client' : 'Artist' }}: {{ $other->name }} · {{ $order->price_formatted }}</p>
        </div>
        <span class="o-badge o-b-{{ $order->status }}">{{ $order->statusLabel() }}</span>
    </div>

    @include('partials.order-tracker', ['order' => $order, 'mini' => true])

    <div class="flex flex-wrap gap-2 mt-4">
        <a href="{{ route('orders.show', $order) }}" class="o-btn ghost">Lihat detail</a>
        @if (auth()->id() === $order->artist_id && $order->status === 'pending')
            <form method="POST" action="{{ route('orders.transition', [$order, 'accept']) }}">@csrf<button class="o-btn">Terima</button></form>
            <form method="POST" action="{{ route('orders.transition', [$order, 'reject']) }}">@csrf<button class="o-btn danger">Tolak</button></form>
        @endif
        @if (auth()->id() === $order->client_id && $order->status === 'awaiting_payment')
            <form method="POST" action="{{ route('orders.pay', $order) }}">@csrf<button class="o-btn alt">Bayar {{ $order->price_formatted }}</button></form>
        @endif
    </div>
</div>
