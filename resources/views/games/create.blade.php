<x-layout title="Nouvelle partie" :full="true">
    <form method="POST" action="{{ route('games.store') }}">
        @csrf
        <section class="grid border-b border-black lg:grid-cols-3">
            <div class="border-b border-black bg-brand p-6 sm:p-10 lg:col-span-2 lg:border-r lg:border-b-0">
                <h1 class="font-display text-4xl leading-tight font-medium sm:text-6xl">Nouvelle partie</h1>
                <p class="mt-3">Choisis ton pseudo, puis ton rôle de développeur.</p>
            </div>
            <div class="p-6 sm:p-10">
                <label for="player_name" class="label">Pseudo du joueur</label>
                <input id="player_name" name="player_name" value="{{ old('player_name', $defaultName) }}" required maxlength="50" class="input">
                @error('player_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </section>

        <h2 class="border-b border-black px-6 py-3 text-xs font-medium uppercase tracking-widest sm:px-10">
            Rôle
            @error('role_id') <span class="ml-2 normal-case tracking-normal text-red-600">{{ $message }}</span> @enderror
        </h2>

        <fieldset class="grid gap-px border-b border-black bg-black sm:grid-cols-2 lg:grid-cols-3">
            <legend class="sr-only">Rôle</legend>
            @foreach ($roles as $role)
                <label @class([
                    'group relative flex min-h-44 flex-col justify-between gap-4 bg-white p-6 transition-colors',
                    'cursor-pointer hover:bg-paper has-checked:bg-brand has-checked:hover:bg-brand' => $role->is_available,
                    'cursor-not-allowed text-black/35' => ! $role->is_available,
                ])>
                    <input type="radio" name="role_id" value="{{ $role->id }}" class="peer sr-only"
                           @checked(old('role_id') == $role->id) @disabled(! $role->is_available) required>
                    <span class="flex items-start justify-between gap-3">
                        <span class="font-display text-xl font-medium">{{ $role->name }}</span>
                        @if ($role->is_available)
                            <span class="grid size-6 shrink-0 place-items-center border border-black bg-white group-has-checked:bg-black"></span>
                        @else
                            <span class="tag border-black/30">Bientôt</span>
                        @endif
                    </span>
                    <span class="text-sm">{{ $role->description }}</span>
                </label>
            @endforeach
        </fieldset>

        <div class="sticky bottom-0 border-b border-black bg-white p-4 sm:p-6">
            <button class="btn-primary w-full sm:ml-auto sm:flex sm:w-72">Lancer la partie <x-arrow /></button>
        </div>
    </form>
</x-layout>
