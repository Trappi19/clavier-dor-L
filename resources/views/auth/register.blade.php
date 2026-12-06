<x-layout title="Inscription" :full="true">
    <div class="grid min-h-[calc(100vh-5rem)] lg:grid-cols-2">
        <div class="hidden flex-col justify-end border-r border-black bg-lime p-10 lg:flex">
            <h1 class="font-display text-6xl leading-[1.05] font-medium tracking-tight">Rejoins la compétition.</h1>
        </div>

        <div class="flex items-center justify-center p-6 sm:p-10">
            <form method="POST" action="{{ route('register') }}" class="w-full max-w-md">
                @csrf
                <h1 class="font-display text-3xl font-medium lg:hidden">Inscription</h1>
                <p class="mt-2 text-black/60 lg:mt-0">Seuls les joueurs inscrits peuvent participer.</p>

                <div class="mt-8 space-y-5">
                    <div>
                        <label for="name" class="label">Nom</label>
                        <input id="name" name="name" value="{{ old('name') }}" required autofocus maxlength="50" autocomplete="nickname" class="input">
                        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="input">
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="label">Mot de passe · 8 caractères min.</label>
                        <input id="password" name="password" type="password" required autocomplete="new-password" class="input">
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="label">Confirmer le mot de passe</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="input">
                    </div>
                </div>

                <button class="btn-primary mt-8 w-full">Créer mon compte <x-arrow /></button>
                <a href="{{ route('login') }}" class="btn mt-3 w-full">J'ai déjà un compte <x-arrow /></a>
            </form>
        </div>
    </div>
</x-layout>
