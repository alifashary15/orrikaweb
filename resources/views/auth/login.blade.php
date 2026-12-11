<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div x-data="{ demo(email, pass) { $refs.email.value = email; $refs.password.value = pass; $refs.form.submit(); } }">
        <h1 class="o-h2" style="font-size:2rem;margin-bottom:1.1rem">Masuk <span class="o-hl">yuk!</span></h1>

        @if (config('orrika.demo_login'))
            <p class="text-sm font-semibold" style="margin-bottom:.6rem"><x-icon name="zap" /> Coba cepat pakai akun demo</p>
            <div class="o-demo">
                @foreach (config('orrika.demo_accounts') as $d)
                    <button type="button" class="{{ $d['tone'] }}" @click="demo('{{ $d['email'] }}', '{{ $d['password'] }}')">
                        <span><x-icon :name="$d['icon']" /></span>
                        Demo {{ $d['label'] }}
                        <small>{{ $d['hint'] }}</small>
                    </button>
                @endforeach
            </div>
            <div class="o-or">atau masuk manual</div>
        @endif

        <form method="POST" action="{{ route('login') }}" x-ref="form">
            @csrf

            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" x-ref="email" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="password" value="Kata sandi" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" x-ref="password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 shadow-sm" name="remember">
                    <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                @endif

                <x-primary-button class="ms-3">Masuk</x-primary-button>
            </div>

            <p class="text-sm text-center mt-5">Belum punya akun? <a href="{{ route('register') }}" class="underline font-bold">Daftar</a></p>
        </form>
    </div>
</x-guest-layout>
