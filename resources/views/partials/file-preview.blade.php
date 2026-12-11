<div class="mt-3">
    @if ($f->isImage())
        <a href="{{ $f->url }}" target="_blank"><img src="{{ $f->url }}" alt="{{ $f->original_name }}" class="max-h-72 rounded-xl border border-black"></a>
    @else
        <a href="{{ $f->url }}" target="_blank" class="o-btn ghost"><x-icon name="file-text" /> {{ $f->original_name }}</a>
    @endif
    <p class="text-xs text-gray-500 mt-1">
        {{ $f->typeLabel() }} · {{ $f->user->name ?? '' }} · {{ $f->created_at->diffForHumans() }}
        @if ($f->note) — “{{ $f->note }}” @endif
        · <a href="{{ $f->url }}" download class="underline">Unduh</a>
    </p>
</div>
