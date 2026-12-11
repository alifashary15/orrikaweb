<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-extrabold">Notifikasi</h1>
            <form method="POST" action="{{ route('notifications.readAll') }}">@csrf<button class="o-btn ghost">Tandai semua dibaca</button></form>
        </div>

        <div class="space-y-3">
            @forelse ($notifications as $n)
                <a href="{{ route('notifications.open', $n->id) }}" class="o-card block p-4" @unless ($n->read_at) style="background:var(--lime)" @endunless>
                    <div class="flex justify-between gap-3">
                        <b>{{ $n->data['title'] }}</b>
                        <span class="text-xs text-gray-500 shrink-0">{{ $n->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-600">{{ $n->data['message'] }}</p>
                    @unless ($n->read_at)<span class="o-badge o-b-review mt-2">Baru</span>@endunless
                </a>
            @empty
                <div class="o-card p-10 text-center text-gray-500">Belum ada notifikasi.</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $notifications->links() }}</div>
    </div>
</x-app-layout>
