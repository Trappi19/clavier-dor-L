<x-layout title="Inscription">
    <div class="mx-auto max-w-md">
        <h1 class="text-2xl font-bold">Créer un compte</h1>
        <p class="mt-1 text-slate-400">Seuls les joueurs inscrits peuvent participer.</p>

        <form method="POST" action="{{ route('register') }}" class="card mt-6 space-y-4">
            @csrf
            <div>
                <label for="name" class="label">Nom</label>
                <input id="name" name="name" value="{{ old('name') }}" required autofocus maxlength="50" autocomplete="nickname" class="input">
                @error('name') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="input">
                @error('email') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="label">Mot de passe <span class="text-slate-500">(8 caractères min.)</span></label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="input">
                @error('password') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="label">Confirmer le mot de passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="input">
            </div>
            <button class="btn-primary w-full">Créer mon compte</button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-400">
            Déjà inscrit ? <a href="{{ route('login') }}" class="text-gold-400 hover:underline">Connecte-toi</a>
        </p>
    </div>
</x-layout>
