<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div x-data="{ r: '{{ old('role', 'client') }}' }">
            <x-input-label value="Daftar sebagai" />
            <div class="grid grid-cols-2 gap-3 mt-2">
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="client" x-model="r" class="sr-only">
                    <span class="o-choice" :class="r === 'client' ? 'on' : ''"><x-icon name="shopping-bag" class="o-i o-i-lg" /><br>Client<br><small class="text-gray-500">Pesan komisi</small></span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="artist" x-model="r" class="sr-only">
                    <span class="o-choice" :class="r === 'artist' ? 'on' : ''"><x-icon name="palette" class="o-i o-i-lg" /><br>Artist<br><small class="text-gray-500">Terima komisi</small></span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="username" value="Username" />
            <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="email" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi password" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">Sudah punya akun?</a>
            <x-primary-button class="ms-4">Daftar</x-primary-button>
        </div>
    </form>
</x-guest-layout>
