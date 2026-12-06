<x-layout title="Résultats" :full="true">
    <section class="grid border-b border-black lg:grid-cols-3">
        <div class="border-b border-black bg-brand p-6 sm:p-10 lg:col-span-2 lg:border-r lg:border-b-0">
            <span class="tag">Partie terminée</span>
            <h1 class="mt-6 font-display text-4xl leading-tight font-medium sm:text-6xl">{{ $game->player_name }}</h1>
            <p class="mt-2">{{ $game->role?->name ?? 'Aucun rôle' }} · {{ $game->finished_at?->format('d/m/Y à H:i') }}</p>
        </div>
        <div class="flex flex-col justify-between gap-6 bg-sun p-6 sm:p-10">
            <p class="label">Score total</p>
            <p class="font-display text-7xl font-medium sm:text-8xl">{{ $game->total_score }}</p>
            <p class="text-sm">100 points de base, hors bonus et malus de rôle</p>
        </div>
    </section>

    <section class="border-b border-black">
        <div class="hidden grid-cols-[1fr_10rem_10rem] border-b border-black px-6 py-3 text-xs uppercase tracking-widest sm:grid sm:px-10">
            <span>Thème</span><span class="text-right">Bonnes réponses</span><span class="text-right">Points</span>
        </div>
        @foreach ($themes as $theme)
            <div class="grid grid-cols-[1fr_auto] items-center gap-x-6 border-b border-black px-6 py-5 last:border-b-0 sm:grid-cols-[1fr_10rem_10rem] sm:px-10">
                <span class="flex items-center gap-4 font-medium">
                    <span class="size-5 shrink-0 border border-black" style="background-color: {{ $theme->color() }}"></span>
                    {{ $theme->name }}
                </span>
                <span class="hidden text-right sm:block">{{ $correctByTheme[$theme->position] ?? 0 }}/20</span>
                <span class="text-right font-display text-xl font-medium">{{ $game->theme_scores[$theme->position - 1] }}</span>
            </div>
        @endforeach
    </section>

    <section class="grid gap-px border-b border-black bg-black sm:grid-cols-3">
        <div class="bg-white p-6"><a href="{{ route('games.pdf', $game) }}" class="btn-primary w-full">Télécharger le PDF <x-arrow /></a></div>
        <div class="bg-white p-6"><a href="{{ route('games.create') }}" class="btn w-full">Rejouer <x-arrow /></a></div>
        <div class="bg-white p-6"><a href="{{ route('games.index') }}" class="btn w-full">Mes parties <x-arrow /></a></div>
    </section>
</x-layout>
