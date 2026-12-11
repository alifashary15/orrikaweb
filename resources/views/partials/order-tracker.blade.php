@php
    $stage = $order->trackStage();
    $step = $order->stepIndex();
    $dead = in_array($order->status, ['rejected', 'cancelled', 'refunded']);
    $mini = $mini ?? false;
    $latest = fn ($t) => $order->files->where('type', $t)->sortByDesc('id')->first();
    $labels = ['none' => 'Hasil final belum diunggah', 'final' => 'Hasil final tersedia'];
    $stageIcon = ['none' => 'clock', 'final' => 'check-circle'];
@endphp

@if ($dead)
    <p class="text-sm font-semibold">Pesanan ini {{ strtolower($order->statusLabel()) }}.</p>
@else
    <div class="o-steps">
        @foreach (\App\Models\Order::STEPS as $i => $label)
            <div class="o-step {{ $i <= $step ? 'on' : '' }}"><span>@if ($i < $step)<x-icon name="check" />@else {{ $i + 1 }} @endif</span>{{ $label }}</div>
        @endforeach
    </div>

    <div class="o-stage o-stage-{{ $stage }}">
        <b class="text-sm"><x-icon :name="$stageIcon[$stage]" /> {{ $labels[$stage] }}</b>

        @unless ($mini)
            @if ($stage === 'none')
                <p class="text-sm mt-1">Kamu akan menerima notifikasi saat hasil final diunggah. Progres/sketsa dikirim lewat chat.</p>
                <p class="text-xs mt-2">
                    @if ($order->files->where('type', 'reference')->count())
                        <x-icon name="paperclip" /> Referensi dari client sudah terkirim ({{ $order->files->where('type', 'reference')->count() }} file).
                    @else
                        <x-icon name="paperclip" /> Belum ada referensi dari client.
                    @endif
                </p>
            @else
                @include('partials.file-preview', ['f' => $latest($stage)])
            @endif
        @endunless
    </div>
@endif
