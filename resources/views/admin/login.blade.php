<x-guest-layout>
    <div class="text-center mb-4">
        <span class="dl-badge">Area Admin</span>
        <h1 class="dl-gold-text" style="font-size:1.6rem;margin-top:.6rem;font-weight:700">Masuk sebagai Admin</h1>
    </div>

    @auth
        <div class="dl-alert">Kamu sedang login sebagai {{ Auth::user()->name }}. Masuk sebagai admin akan mengganti sesi ini.</div>
    @endauth

    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember" class="inline-flex items-center">
                <input id="remember" type="checkbox" class="rounded border-gray-300 shadow-sm" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-4">
            <a class="underline text-sm text-gray-600" href="{{ route('login') }}">Login pelanggan</a>
            <x-primary-button>Masuk Admin</x-primary-button>
        </div>
    </form>
</x-guest-layout>
