<x-app-layout>
    {{-- ===== HERO ===== --}}
    <section class="o-wrap">
        <div class="o-hero">
            <div>
                <span class="o-eyebrow">Marketplace komisi ilustrasi</span>
                <h1 class="o-h1" style="margin-top:1rem">Pesan komisi dari artist <span class="o-hl">favoritmu.</span></h1>
                <p class="o-lead" style="margin-top:1.3rem">Pilih paket, kirim brief, pantau progres, dan terima hasil final — semua di satu tempat.</p>

                <div class="o-row" style="margin-top:1.6rem">
                    <a href="{{ route('explore') }}" class="o-btn">Jelajah artist <span class="o-ic"><x-icon name="arrow-up-right" /></span></a>
                    @guest
                        <a href="{{ route('register') }}" class="o-btn ghost">Daftar sebagai artist <span class="o-ic"><x-icon name="arrow-up-right" /></span></a>
                    @else
                        <a href="{{ route('dashboard') }}" class="o-btn ghost">Ke dashboard <span class="o-ic"><x-icon name="arrow-up-right" /></span></a>
                    @endguest
                </div>

                <div class="o-chips">
                    @foreach (['Half body', 'Full body', 'Chibi', 'Emote', 'Fanart', 'Sampul'] as $c)
                        <a href="{{ route('explore', ['category' => [$c]]) }}" class="o-chip">{{ $c }}</a>
                    @endforeach
                </div>

                @isset($stats)
                    <div class="o-stats">
                        <div><b>{{ $stats['artist'] ?? 0 }}</b><span>artist</span></div>
                        <div><b>{{ $stats['layanan'] ?? 0 }}</b><span>layanan dibuka</span></div>
                        <div><b>{{ $stats['selesai'] ?? 0 }}</b><span>komisi selesai</span></div>
                    </div>
                @endisset
            </div>

            <div class="o-stack" aria-hidden="true">
                <span class="o-spark s1">✦</span><span class="o-spark s2">✦</span>
                <div class="o-sticker a">
                    <span class="o-pill">1 · Brief</span>
                    <b>Kirim brief &amp; referensi</b>
                    <small>Artist menyetujui dulu sebelum kamu bayar.</small>
                </div>
                <div class="o-sticker b">
                    <span class="o-pill">2 · Progres</span>
                    <b>Pantau lewat chat</b>
                    <small>Sketsa, revisi, dan hasil final tercatat rapi.</small>
                </div>
                <div class="o-sticker c">
                    <span class="o-pill">3 · Bayar</span>
                    <b>Bayar lewat GoPay</b>
                    <small>Artist telat dari deadline? Kamu bisa refund.</small>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== PITA BERJALAN ===== --}}
    @php
        $words = ['Ilustrasi', 'Chibi', 'Emote', 'Half body', 'Full body', 'Fanart', 'Sampul'];
    @endphp
    <div class="o-ribbons" aria-hidden="true">
        <div class="o-ribbon lime"><div class="o-track">
            @for ($i = 0; $i < 4; $i++) @foreach ($words as $w)<span>{{ $w }}</span><em>✦</em>@endforeach @endfor
        </div></div>
        <div class="o-ribbon ink"><div class="o-track">
            @for ($i = 0; $i < 4; $i++) @foreach (['Pesan', 'Pantau', 'Terima', 'Review'] as $w)<span>{{ $w }}</span><em>✦</em>@endforeach @endfor
        </div></div>
    </div>

    {{-- ===== LAYANAN TERBARU ===== --}}
    <section class="o-wrap" style="padding-top:1.5rem">
        <div class="o-row" style="justify-content:space-between;align-items:flex-end;margin-bottom:1.6rem">
            <div>
                <span class="o-eyebrow">Layanan terbaru</span>
                <h2 class="o-h2" style="margin-top:.8rem">Karya baru, <span class="o-hl">siap dipesan.</span></h2>
            </div>
            <a href="{{ route('explore') }}" class="o-btn ghost">Lihat semua <span class="o-ic"><x-icon name="arrow-up-right" /></span></a>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse ($services as $service)
                @include('partials.service-card', ['service' => $service])
            @empty
                <p class="col-span-full text-center text-gray-500 py-10">Belum ada layanan.</p>
            @endforelse
        </div>
    </section>

    {{-- ===== CARA KERJA ===== --}}
    <section id="cara-kerja" class="o-dark" style="margin-top:5rem">
        <div class="o-wrap">
            <span class="o-eyebrow">Cara kerja</span>
            <h2 class="o-h2" style="margin-top:.9rem;max-width:40rem">Empat langkah dari ide ke <span class="o-hl">karya jadi.</span></h2>

            <div class="o-steps4">
                <div class="o-sc" style="background:var(--cream)">
                    <div class="top"><span class="num">1</span><span class="o-pill">Client</span></div>
                    <h3>Pilih &amp; kirim brief</h3>
                    <p>Pilih paket dari artist, tulis brief, dan lampirkan referensi.</p>
                </div>
                <div class="o-sc o-g3">
                    <div class="top"><span class="num">2</span><span class="o-pill">Artist</span></div>
                    <h3>Artist menyetujui</h3>
                    <p>Artist menerima atau menolak. Kamu baru membayar setelah disetujui.</p>
                </div>
                <div class="o-sc o-g1">
                    <div class="top"><span class="num">3</span><span class="o-pill">GoPay</span></div>
                    <h3>Bayar &amp; dikerjakan</h3>
                    <p>Setelah dibayar, deadline berjalan. Progres dikirim lewat chat.</p>
                </div>
                <div class="o-sc o-g2">
                    <div class="top"><span class="num">4</span><span class="o-pill">Review</span></div>
                    <h3>Revisi &amp; selesai</h3>
                    <p>Minta revisi sesuai jatah paket, setujui hasil, lalu beri rating.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== KENAPA ORRIKA ===== --}}
    <section class="o-wrap" style="padding-top:5rem">
        <span class="o-eyebrow">Kenapa Orrika</span>
        <h2 class="o-h2" style="margin-top:.9rem;max-width:40rem">Komisi yang jelas, <span class="o-hl sky">tanpa tebak-tebakan.</span></h2>
        <div class="o-why">
            <div>
                <div class="ico o-g3"><x-icon name="tag" /></div>
                <h3>Harga & revisi jelas</h3>
                <p>Harga, estimasi hari, dan jatah revisi tertera di tiap paket sebelum kamu memesan.</p>
            </div>
            <div>
                <div class="ico o-g2"><x-icon name="clock" /></div>
                <h3>Ada deadline</h3>
                <p>Deadline dihitung sejak pembayaran. Kalau artist terlambat, client bisa mengajukan refund.</p>
            </div>
            <div>
                <div class="ico o-g1"><x-icon name="star" /></div>
                <h3>Review dari client</h3>
                <p>Rating dan komentar hanya bisa diberikan setelah komisi benar-benar selesai.</p>
            </div>
        </div>
    </section>

    {{-- ===== FAQ ===== --}}
    <section id="faq" class="o-wrap" style="padding-top:5rem">
        <div class="o-faqgrid" x-data="{ open: 1 }">
            <div>
                <span class="o-eyebrow">FAQ</span>
                <h2 class="o-h2" style="margin-top:.9rem">Pertanyaan <span class="o-hl rose">umum.</span></h2>
                <div class="o-note">
                    <b style="font-family:var(--display);font-size:1.15rem">Masih bingung?</b>
                    <p style="font-size:.9rem;margin:.4rem 0 .9rem">Tanya langsung ke artist lewat chat sebelum memesan.</p>
                    <a href="{{ route('explore') }}" class="o-btn">Cari artist <span class="o-ic"><x-icon name="arrow-up-right" /></span></a>
                </div>
            </div>
            <div>
                @php
                    $faqs = [
                        ['Bagaimana cara membayar?', 'Setelah artist menyetujui pesanan, klik tombol bayar di halaman pesanan. Pembayaran lewat GoPay (Midtrans, mode sandbox sehingga tidak memakai uang sungguhan).'],
                        ['Bagaimana kalau artist terlambat?', 'Deadline dihitung sejak pembayaran terkonfirmasi. Jika artist belum mengunggah hasil final setelah deadline, client bisa mengajukan refund dari halaman pesanan.'],
                        ['Berapa kali saya boleh minta revisi?', 'Sesuai jatah revisi yang tertulis di paket layanan. Jatah yang sudah terpakai tampil di halaman pesanan.'],
                        ['Kapan pesanan dibatalkan otomatis?', 'Pesanan yang tidak direspons artist selama 3 hari atau tidak dibayar selama 2 hari akan dibatalkan otomatis. Hasil final yang tidak direspons client selama 7 hari dianggap selesai.'],
                        ['Bagaimana cara jadi artist?', 'Daftar dan pilih peran Artist, lalu buat layanan dan unggah portofolio dari menu di navigasi.'],
                    ];
                @endphp
                @foreach ($faqs as $i => [$q, $a])
                    @php
                        $n = $i + 1;
                    @endphp
                    <div class="o-faq" :class="open === {{ $n }} ? 'open' : ''">
                        <button type="button" @click="open = open === {{ $n }} ? 0 : {{ $n }}" :aria-expanded="open === {{ $n }}">
                            <span>{{ $q }}</span>
                            <span class="tg" x-text="open === {{ $n }} ? '×' : '+'">+</span>
                        </button>
                        <div class="ans" x-show="open === {{ $n }}" x-cloak x-transition>{{ $a }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
