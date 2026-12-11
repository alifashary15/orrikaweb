<x-app-layout>
    <div class="max-w-2xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-extrabold mb-4">Pesan komisi</h1>

        <div class="o-card p-5 mb-5 flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl border border-black {{ $service->gradient }}"></div>
            <div>
                <b>{{ $service->title }}</b>
                <p class="text-sm text-gray-500">{{ $service->artist->name }} · ±{{ $service->delivery_days }} hari · {{ $service->max_revisions }}× revisi</p>
                <p class="font-extrabold">{{ $service->price_formatted }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('orders.store', $service) }}" enctype="multipart/form-data" class="o-card p-6 space-y-4">
            @csrf
            <div>
                <label class="font-semibold text-sm">Brief karakter / ide</label>
                <textarea name="brief" rows="6" class="o-in mt-1" placeholder="Jelaskan karakter, pose, warna, suasana…" required>{{ old('brief') }}</textarea>
                @error('brief')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="font-semibold text-sm">Referensi (opsional)</label>
                <input type="file" name="reference" accept=".jpg,.jpeg,.png,.webp,.pdf" class="o-in mt-1">
                @error('reference')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                <p class="text-xs text-gray-500 mt-1">JPG, PNG, WEBP, atau PDF, maks. 10 MB.</p>
            </div>
            <button class="o-btn">Kirim pesanan</button>
        </form>
    </div>
</x-app-layout>
