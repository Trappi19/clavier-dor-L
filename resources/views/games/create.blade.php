<x-layout title="Nouvelle partie">
    <h1 class="text-2xl font-bold sm:text-3xl">Nouvelle partie</h1>
    <p class="mt-1 text-slate-400">Choisis ton pseudo et ton rôle de développeur.</p>

    <form method="POST" action="{{ route('games.store') }}" class="mt-6 space-y-6">
        @csrf

        <div class="card">
            <label for="player_name" class="label">Pseudo du joueur</label>
            <input id="player_name" name="player_name" value="{{ old('player_name', $defaultName) }}" required maxlength="50" class="input">
            @error('player_name') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <fieldset>
            <legend class="mb-3 text-lg font-semibold">Rôle</legend>
            @error('role_id') <p class="mb-3 text-sm text-red-400">{{ $message }}</p> @enderror

            <div class="grid gap-3 sm:grid-cols-2">
                @foreach ($roles as $role)
                    <label @class([
                        'card relative block cursor-pointer p-4! transition has-checked:border-gold-400 has-checked:bg-gold-400/10',
                        'pointer-events-none opacity-40' => ! $role->is_available,
                    ])>
                        <input type="radio" name="role_id" value="{{ $role->id }}" class="peer sr-only"
                               @checked(old('role_id') == $role->id) @disabled(! $role->is_available) required>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-semibold peer-checked:text-gold-400">{{ $role->name }}</span>
                            @unless ($role->is_available)
                                <span class="rounded-full bg-slate-800 px-2 py-0.5 text-xs text-slate-400">Bientôt</span>
                            @endunless
                        </div>
                        <p class="mt-1 text-sm text-slate-400">{{ $role->description }}</p>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div class="sticky bottom-0 -mx-4 border-t border-slate-800 bg-slate-950/95 px-4 py-3 sm:static sm:mx-0 sm:border-0 sm:bg-transparent sm:p-0">
            <button class="btn-primary w-full sm:w-auto">Lancer la partie</button>
        </div>
    </form>
</x-layout>
