<x-layout title="Connexion">
    <div class="mx-auto max-w-md">
        <h1 class="text-2xl font-bold">Connexion</h1>
        <p class="mt-1 text-slate-400">Content de te revoir !</p>

        <form method="POST" action="{{ route('login') }}" class="card mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="input">
                @error('email') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="label">Mot de passe</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="input">
                @error('password') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-300">
                <input type="checkbox" name="remember" class="size-4 rounded border-slate-600 bg-slate-950 accent-gold-400">
                Se souvenir de moi
            </label>
            <button class="btn-primary w-full">Se connecter</button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-400">
            Pas encore de compte ? <a href="{{ route('register') }}" class="text-gold-400 hover:underline">Inscris-toi</a>
        </p>
    </div>
</x-layout>
