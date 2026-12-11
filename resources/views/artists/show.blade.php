<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 pb-6" style="padding-top:.5rem">

        {{-- ===== HERO ===== --}}
        <section class="o-aphero">
            <span class="shape sh1"></span><span class="shape sh2"></span><span class="shape sh3"></span>
            <span class="o-spark" aria-hidden="true">✦</span>

            <div class="o-apgrid">
                <div class="o-apavatar" aria-hidden="true">
                    {{ $artist->initial }}
                    <span class="o-apstatus {{ $services->count() ? '' : 'off' }}"><i class="o-live {{ $services->count() ? '' : 'off' }}"></i>{{ $services->count() ? 'Buka komisi' : 'Komisi tutup' }}</span>
                </div>

                <div>
                    <span class="o-eyebrow">Artist</span>
                    <h1 class="o-apname" style="margin-top:.6rem">{{ $artist->name }}</h1>
                    <span class="o-handle">{{ '@' . $artist->username }}</span>

                    <p class="o-lead" style="margin-top:1rem;opacity:1">{{ $artist->bio ?: 'Artist ini belum menulis bio.' }}</p>

                    @if ($ratingCount > 0)
                        <p style="margin-top:.9rem;font-weight:700">
                            <span style="font-size:1.15rem">@include('partials.stars', ['value' => $ratingAvg])</span>
                            <b style="font-size:1.1rem">{{ number_format($ratingAvg, 1) }}</b>
                            <span style="opacity:.75">· {{ $ratingCount }} review</span>
                        </p>
                    @endif

                    <div class="o-row" style="margin-top:1.4rem">
                        @auth
                            @if (auth()->user()->isClient())
                                <button type="button" x-data class="o-btn" @click="$dispatch('open-chat', { userId: {{ $artist->id }} })"><x-icon name="message-circle" /> Chat artist</button>
                            @elseif (auth()->id() === $artist->id)
                                <a href="{{ route('artist.portfolio.index') }}" class="o-btn"><x-icon name="image" /> Kelola portofolio</a>
                                <a href="{{ route('artist.services.index') }}" class="o-btn lime">Layanan saya</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="o-btn"><x-icon name="message-circle" /> Masuk untuk chat</a>
                        @endauth
                        <a href="#layanan" class="o-btn ghost">Lihat layanan <span class="o-ic"><x-icon name="arrow-down" /></span></a>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== STATISTIK ===== --}}
        <div class="o-apstats">
            <div class="o-stat o-g1"><b>{{ $ratingCount ? number_format($ratingAvg, 1) : '–' }}</b><span><x-icon name="star" /> Rating</span></div>
            <div class="o-stat o-g3"><b>{{ $services->count() }}</b><span><x-icon name="palette" /> Layanan dibuka</span></div>
            <div class="o-stat o-g4"><b>{{ $selesai }}</b><span><x-icon name="check-circle" /> Komisi selesai</span></div>
            <div class="o-stat o-g2"><b style="font-size:1.55rem;padding:.35rem 0">{{ $artist->created_at->locale('id')->translatedFormat('M Y') }}</b><span><x-icon name="calendar" /> Bergabung</span></div>
        </div>
    </div>

    {{-- ===== PITA ===== --}}
    <div class="o-ribbons one" aria-hidden="true">
        <div class="o-ribbon ink"><div class="o-track">
            @for ($i = 0; $i < 6; $i++)
                @foreach (array_merge([$artist->name], $services->pluck('category')->unique()->all(), ['Open komisi']) as $w)<span>{{ $w }}</span><em>✦</em>@endforeach
            @endfor
        </div></div>
    </div>

    <div class="max-w-6xl mx-auto px-4 pb-6">

        {{-- ===== PORTOFOLIO ===== --}}
        <section class="o-anchor" x-data="{ src: null }" @keydown.escape.window="src = null">
            <span class="o-eyebrow">Portofolio</span>
            <h2 class="o-h2" style="margin:.7rem 0 1.4rem">Galeri <span class="o-hl">karya.</span></h2>

            @if ($portfolio->count())
                <div class="o-masonry">
                    @foreach ($portfolio as $it)
                        <button type="button" class="o-frame" @click="src = '{{ $it->url }}'" aria-label="Perbesar karya {{ $it->title }}">
                            <img src="{{ $it->url }}" alt="{{ $it->title ?: 'Karya ' . $artist->name }}" loading="lazy">
                            @if ($it->title)<span>{{ $it->title }}</span>@endif
                        </button>
                    @endforeach
                </div>
            @else
                <div class="o-empty"><x-icon name="image" />Belum ada karya di portofolio.</div>
            @endif

            <div class="o-lightbox" x-show="src" x-cloak x-transition.opacity @click="src = null">
                <img :src="src" alt="Karya diperbesar" @click.stop>
                <button type="button" @click="src = null" aria-label="Tutup">×</button>
            </div>
        </section>

        {{-- ===== LAYANAN ===== --}}
        <section id="layanan" class="o-sec o-anchor">
            <span class="o-eyebrow">Layanan</span>
            <h2 class="o-h2" style="margin:.7rem 0 1.4rem">Pilih <span class="o-hl sky">paketmu.</span></h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse ($services as $service)
                    @include('partials.service-card', ['service' => $service])
                @empty
                    <div class="col-span-full o-empty"><x-icon name="moon" />Belum ada layanan yang dibuka. Cek lagi nanti ya!</div>
                @endforelse
            </div>
        </section>

        {{-- ===== REVIEW ===== --}}
        <section class="o-sec o-anchor">
            <span class="o-eyebrow">Review</span>
            <h2 class="o-h2" style="margin:.7rem 0 1.4rem">Kata <span class="o-hl rose">client.</span></h2>

            @if ($ratingCount > 0)
                <div class="o-rvgrid">
                    <aside class="o-rvsum">
                        <div class="o-big">{{ number_format($ratingAvg, 1) }}</div>
                        <div style="font-size:1.3rem;margin:.3rem 0">@include('partials.stars', ['value' => $ratingAvg])</div>
                        <p style="font-weight:700;font-size:.9rem">dari {{ $ratingCount }} review</p>
                        <div style="margin-top:1rem">
                            @foreach ([5, 4, 3, 2, 1] as $star)
                                <div class="o-bar">
                                    <span>{{ $star }}★</span>
                                    <i><u style="width:{{ round((($dist[$star] ?? 0) / $ratingCount) * 100) }}%"></u></i>
                                    <em>{{ $dist[$star] ?? 0 }}</em>
                                </div>
                            @endforeach
                        </div>
                    </aside>

                    <div>
                        @foreach ($reviews as $review)
                            <article class="o-rv">
                                <div class="who">
                                    <span class="o-avatar">{{ mb_strtoupper(mb_substr($review->client->name ?? 'C', 0, 1)) }}</span>
                                    <div>
                                        <b>{{ $review->client->name ?? 'Client' }}</b>
                                        <div style="font-size:.78rem;opacity:.7;font-weight:600">{{ $review->created_at->locale('id')->diffForHumans() }}@if ($review->service) · {{ $review->service->title }}@endif</div>
                                    </div>
                                    <span style="margin-left:auto;margin-right:2.4rem">@include('partials.stars', ['value' => $review->rating])</span>
                                </div>
                                @if ($review->comment)
                                    <blockquote>{{ $review->comment }}</blockquote>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="o-empty"><x-icon name="star" />Belum ada review. Jadilah yang pertama memesan!</div>
            @endif
        </section>

        {{-- ===== CTA ===== --}}
        @if ($services->count())
            <section class="o-sec">
                <div class="o-apcta">
                    <h2 class="o-h2" style="max-width:30rem">Suka karya {{ $artist->name }}? <span class="o-outline">Pesan sekarang.</span></h2>
                    <a href="#layanan" class="o-btn">Pilih layanan <span class="o-ic"><x-icon name="arrow-up" /></span></a>
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
