@php($cta = $cta ?? false)
<footer class="o-foot">
    <div class="o-wrap">
        @if ($cta)
            <div class="o-foot-cta">
                <h2 class="o-h1" style="max-width:44rem">Siap bikin <span class="o-outline">karya baru?</span></h2>
                <div class="o-row">
                    <a href="{{ route('explore') }}" class="o-btn">Jelajah layanan <span class="o-ic"><x-icon name="arrow-up-right" /></span></a>
                    @guest
                        <a href="{{ route('register') }}" class="o-btn ghost">Gabung sebagai artist <span class="o-ic"><x-icon name="arrow-up-right" /></span></a>
                    @else
                        <a href="{{ route('dashboard') }}" class="o-btn ghost">Ke dashboard <span class="o-ic"><x-icon name="arrow-up-right" /></span></a>
                    @endguest
                </div>
            </div>
        @endif

        <div class="o-foot-cols">
            <div>
                <h4>Jelajah</h4>
                <a href="{{ route('explore') }}">Semua layanan</a>
                @foreach (['Half body', 'Full body', 'Chibi', 'Emote'] as $c)
                    <a href="{{ route('explore', ['category' => [$c]]) }}">{{ $c }}</a>
                @endforeach
            </div>
            <div>
                <h4>Akun</h4>
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('orders.index') }}">Semua pesanan</a>
                    <a href="{{ route('profile.edit') }}">Profil saya</a>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
            <div>
                <h4>Artist</h4>
                @auth
                    @if (auth()->user()->isArtist())
                        <a href="{{ route('artist.services.create') }}">Buat layanan</a>
                        <a href="{{ route('artist.portfolio.index') }}">Portofolio</a>
                    @else
                        <a href="{{ route('explore') }}">Cari artist</a>
                    @endif
                @else
                    <a href="{{ route('register') }}">Daftar jadi artist</a>
                @endauth
            </div>
            <div>
                <h4>Bantuan</h4>
                <a href="{{ route('home') }}#cara-kerja">Cara kerja</a>
                <a href="{{ route('home') }}#faq">Pertanyaan umum</a>
            </div>
        </div>

        <div class="o-word" aria-hidden="true">orrika</div>

        <div class="o-foot-bottom">
            <span>© {{ date('Y') }} Orrika · Marketplace komisi ilustrasi</span>
            <span>Pembayaran mode sandbox (uji coba)</span>
        </div>
    </div>
</footer>
