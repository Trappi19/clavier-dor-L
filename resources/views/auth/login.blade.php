<x-layout title="Connexion" :full="true">
    <div class="grid min-h-[calc(100vh-5rem)] lg:grid-cols-2">
        <div class="hidden flex-col justify-end border-r border-black bg-brand p-10 lg:flex">
            <h1 class="font-display text-6xl leading-[1.05] font-medium tracking-tight">Content de te revoir.</h1>
        </div>

        <div class="flex items-center justify-center p-6 sm:p-10">
            <form method="POST" action="{{ route('login') }}" class="w-full max-w-md">
                @csrf
                <h1 class="font-display text-3xl font-medium lg:hidden">Connexion</h1>
                <p class="mt-2 text-black/60 lg:mt-0">Connecte-toi pour jouer.</p>

                <div class="mt-8 space-y-5">
                    <div>
                        <label for="email" class="label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="input">
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="label">Mot de passe</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password" class="input">
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <label class="flex items-center gap-3 text-sm">
                        <input type="checkbox" name="remember" class="size-5 rounded-none border-black accent-black">
                        Se souvenir de moi
                    </label>
                </div>

                <button class="btn-primary mt-8 w-full">Se connecter <x-arrow /></button>
                <a href="{{ route('register') }}" class="btn mt-3 w-full">Créer un compte <x-arrow /></a>
            </form>
        </div>
    </div>
</x-layout>
