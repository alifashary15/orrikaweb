<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-extrabold mb-4">Semua pesanan</h1>
        <div class="space-y-4">
            @forelse ($orders as $order)
                @include('partials.order-row', ['order' => $order])
            @empty
                <p class="text-gray-500">Belum ada pesanan.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    </div>
</x-app-layout>
