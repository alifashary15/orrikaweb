@php
    $me = auth()->user();
    $cta = ! $me
        ? ['Daftar', route('register')]
        : ($me->isArtist() ? ['Buat layanan', route('artist.services.create')] : ['Cari artist', route('explore')]);
@endphp
<header class="o-nav">
    <a href="{{ route('home') }}" class="o-logo" aria-label="Orrika">orrika<i></i></a>

    <nav class="o-navpill" aria-label="Menu utama">
        <a href="{{ route('home') }}" class="o-link {{ request()->routeIs('home') ? 'on' : '' }}">Beranda</a>
        <a href="{{ route('explore') }}" class="o-link {{ request()->routeIs('explore', 'services.show', 'artists.show') ? 'on' : '' }}">Jelajah</a>
        @auth
            <a href="{{ route('dashboard') }}" class="o-link {{ request()->routeIs('dashboard', 'orders.*') ? 'on' : '' }}">Dashboard</a>
            @if ($me->isArtist())
                <a href="{{ route('artist.services.index') }}" class="o-link {{ request()->routeIs('artist.services.*') ? 'on' : '' }}">Layanan saya</a>
                <a href="{{ route('artist.portfolio.index') }}" class="o-link {{ request()->routeIs('artist.portfolio.*') ? 'on' : '' }}">Portofolio</a>
            @endif
        @endauth
        <a href="{{ $cta[1] }}" class="o-cta">{{ $cta[0] }} <span class="o-ic"><x-icon name="arrow-up-right" /></span></a>
    </nav>

    <div class="o-navright">
        @include('partials.theme-toggle')
        @auth
            @php($unread = $me->unreadNotifications()->count())
            <div class="relative" x-data="{ o: false }" @click.outside="o = false">
                <button type="button" class="o-iconbtn" @click="o = !o" aria-label="Notifikasi">
                    <x-icon name="bell" /> @if ($unread)<span class="o-dot">{{ $unread > 9 ? '9+' : $unread }}</span>@endif
                </button>
                <div class="o-pop" x-show="o" x-cloak x-transition>
                    <div class="o-pop-head">
                        <b>Notifikasi</b>
                        <form method="POST" action="{{ route('notifications.readAll') }}">@csrf
                            <button class="text-xs underline font-semibold">Tandai semua dibaca</button>
                        </form>
                    </div>
                    @forelse ($me->notifications()->limit(5)->get() as $n)
                        <a href="{{ route('notifications.open', $n->id) }}" class="o-pop-item {{ $n->read_at ? '' : 'new' }}">
                            {{ $n->data['title'] }}
                            <span class="block text-xs font-normal o-dim">{{ $n->data['message'] }}</span>
                        </a>
                    @empty
                        <p class="o-pop-item text-center o-dim">Belum ada notifikasi</p>
                    @endforelse
                    <a href="{{ route('notifications.index') }}" class="o-pop-item text-center underline font-bold">Lihat semua</a>
                </div>
            </div>

            <div class="relative" x-data="{ o: false }" @click.outside="o = false">
                <button type="button" class="o-iconbtn" @click="o = !o" aria-label="Menu akun">{{ $me->initial }}</button>
                <div class="o-pop" style="width:240px" x-show="o" x-cloak x-transition>
                    <div class="o-pop-head text-sm" style="display:block">
                        <b>{{ $me->name }}</b>
                        <span class="block text-xs o-dim">{{ $me->isArtist() ? 'Artist' : 'Client' }} · {{ '@' . $me->username }}</span>
                    </div>
                    @if ($me->isArtist())
                        <a href="{{ route('artists.show', $me->username) }}" class="o-pop-item"><x-icon name="palette" /> Profil publik</a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="o-pop-item"><x-icon name="user" /> Profil saya</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="o-pop-item w-full text-left font-bold" style="color:#b01e43"><x-icon name="log-out" /> Keluar</button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('login') }}" class="o-btn ghost">Masuk</a>
        @endauth
    </div>

    <nav class="o-navmobile" aria-label="Menu mobile">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('explore') }}">Jelajah</a>
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            @if ($me->isArtist())
                <a href="{{ route('artist.services.index') }}">Layanan saya</a>
                <a href="{{ route('artist.portfolio.index') }}">Portofolio</a>
            @endif
        @else
            <a href="{{ route('register') }}">Daftar</a>
        @endauth
    </nav>
</header>
