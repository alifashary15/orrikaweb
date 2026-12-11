@php($s = $service ?? null)
<div class="space-y-4">
    <div>
        <label class="font-semibold text-sm">Judul layanan</label>
        <input name="title" value="{{ old('title', $s?->title) }}" class="o-in mt-1" required maxlength="120">
        @error('title')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="font-semibold text-sm">Gaya / kategori</label>
            <select name="category" class="o-in mt-1">
                @foreach (\App\Models\Service::CATEGORIES as $c)
                    <option @selected(old('category', $s?->category) === $c)>{{ $c }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="font-semibold text-sm">Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price', $s?->price) }}" class="o-in mt-1" min="10000" step="1000" required>
            @error('price')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="font-semibold text-sm">Estimasi pengerjaan (hari)</label>
            <input type="number" name="delivery_days" value="{{ old('delivery_days', $s?->delivery_days ?? 7) }}" class="o-in mt-1" min="1" max="90" required>
        </div>
        <div>
            <label class="font-semibold text-sm">Jatah revisi</label>
            <input type="number" name="max_revisions" value="{{ old('max_revisions', $s?->max_revisions ?? 2) }}" class="o-in mt-1" min="0" max="10" required>
        </div>
    </div>
    <div>
        <label class="font-semibold text-sm">Deskripsi (apa saja yang termasuk)</label>
        <textarea name="description" rows="5" class="o-in mt-1" required>{{ old('description', $s?->description) }}</textarea>
        @error('description')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="font-semibold text-sm">Gambar sampul (opsional)</label>
        <input type="file" name="cover" accept="image/*" class="o-in mt-1">
        @error('cover')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <label class="flex items-center gap-2 text-sm font-semibold">
        <input type="checkbox" name="is_open" value="1" class="rounded" @checked(old('is_open', $s?->is_open ?? true))> Buka untuk komisi
    </label>
    <button class="o-btn">Simpan</button>
</div>
